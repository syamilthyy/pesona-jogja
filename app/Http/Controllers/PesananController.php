<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\QrCodeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PesananController extends Controller
{
    /**
     * Tampilkan riwayat pesanan milik pembeli yang login (/pesanan)
     */
    public function index(): View|RedirectResponse
    {
        $user = Auth::user();

        if (!$user->isPembeli()) {
            return redirect()->route('home')
                ->with('error', 'Gunakan akun pembeli untuk melihat riwayat pesanan.');
        }

        // Cek kedaluwarsa pesanan yang belum dibayar milik user
        $pendingOrders = Order::where('user_id', $user->id)
            ->where('status', 'menunggu_bayar')
            ->get();
        foreach ($pendingOrders as $pending) {
            $pending->batalkanJikaKedaluwarsa();
        }

        $orders = Order::query()
            ->where('user_id', $user->id)
            ->with(['items.product', 'items.umkmProfile'])
            ->latest('id')
            ->paginate(10);

        return view('pesanan.index', compact('orders'));
    }

    /**
     * Tampilkan detail pesanan pembeli (/pesanan/{kode})
     */
    public function show(string $kode): View|RedirectResponse
    {
        $user = Auth::user();

        if (!$user->isPembeli()) {
            return redirect()->route('home')
                ->with('error', 'Gunakan akun pembeli untuk melihat pesanan.');
        }

        $order = Order::query()
            ->with(['items.product', 'items.umkmProfile', 'user'])
            ->where('kode', $kode)
            ->firstOrFail();

        // Otorisasi ketat: hanya pemilik pesanan yang boleh melihat
        if ($order->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat pesanan ini.');
        }

        // Cek kedaluwarsa batas 24 jam
        $order->batalkanJikaKedaluwarsa();

        // Pastikan payment_token dan batas_bayar_pada terisi jika belum ada
        if (!$order->payment_token) {
            $order->update(['payment_token' => Str::random(32)]);
        }
        if (!$order->batas_bayar_pada && $order->status === 'menunggu_bayar') {
            $order->update(['batas_bayar_pada' => $order->created_at->addDay()]);
        }

        // Siapkan URL & SVG QR Code menggunakan host saat ini (Wi-Fi IP/Domain laptop)
        $baseUrl = request()->schemeAndHttpHost();
        $qrisUrl = $baseUrl . route('qris.bayar', ['kode' => $order->kode, 'token' => $order->payment_token], false);
        $qrisSvg = QrCodeService::generateSvg($qrisUrl, 220);

        // Hitung sisa detik untuk countdown timer
        $sisaDetik = $order->batas_bayar_pada ? max(0, (int) round(now()->diffInSeconds($order->batas_bayar_pada, false))) : 0;

        return view('pesanan.show', compact('order', 'qrisUrl', 'qrisSvg', 'sisaDetik'));
    }

    /**
     * Endpoint polling JSON real-time untuk status pesanan laptop (/pesanan/{kode}/status).
     */
    public function status(string $kode): JsonResponse
    {
        $order = Order::where('kode', $kode)->firstOrFail();

        // Periksa otomatis apakah sudah kedaluwarsa saat polling berjalan
        $order->batalkanJikaKedaluwarsa();

        return response()->json([
            'kode' => $order->kode,
            'status' => $order->status,
            'is_paid' => in_array($order->status, ['dikemas', 'dikirim', 'selesai'], true),
            'is_expired' => $order->status === 'dibatalkan',
            'alasan_batal' => $order->alasan_batal,
            'dibayar_pada' => $order->dibayar_pada?->format('d M Y, H:i'),
            'sisa_detik' => $order->batas_bayar_pada ? max(0, now()->diffInSeconds($order->batas_bayar_pada, false)) : 0,
        ]);
    }

    /**
     * Simulasi pembayaran instan untuk pesanan (khusus demonstrasi C6 / tombol cadangan)
     */
    public function bayar(string $kode): RedirectResponse
    {
        $user = Auth::user();

        if (!$user->isPembeli()) {
            return redirect()->route('home')
                ->with('error', 'Gunakan akun pembeli untuk melakukan pembayaran.');
        }

        $order = Order::where('kode', $kode)->firstOrFail();

        // Otorisasi: hanya pemilik pesanan yang boleh membayar
        if ($order->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk membayar pesanan ini.');
        }

        if ($order->batalkanJikaKedaluwarsa()) {
            return redirect()->route('pesanan.show', $order->kode)
                ->with('error', 'Waktu pembayaran telah melewati batas waktu 24 jam.');
        }

        if ($order->status !== 'menunggu_bayar') {
            return redirect()->route('pesanan.show', $order->kode)
                ->with('info', 'Pesanan ini sudah dibayar atau tidak dalam status menunggu pembayaran.');
        }

        $order->update([
            'status' => 'dikemas',
            'dibayar_pada' => now(),
        ]);

        return redirect()->route('pesanan.show', $order->kode)
            ->with('success', 'Pembayaran berhasil disimulasikan! Pesanan Anda kini berstatus Dikemas.');
    }

    /**
     * Pembatalan manual oleh pembeli sebelum pembayaran lunas.
     */
    public function batal(Request $request, string $kode): RedirectResponse
    {
        $user = Auth::user();

        if (!$user->isPembeli()) {
            return redirect()->route('home')
                ->with('error', 'Gunakan akun pembeli untuk membatalkan pesanan.');
        }

        $order = Order::where('kode', $kode)->firstOrFail();

        if ($order->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk membatalkan pesanan ini.');
        }

        if ($order->status !== 'menunggu_bayar') {
            return redirect()->route('pesanan.show', $order->kode)
                ->with('error', 'Pesanan yang sudah dibayar atau diproses tidak dapat dibatalkan oleh pembeli.');
        }

        $validated = $request->validate([
            'alasan' => ['required', 'string', 'max:255'],
        ], [
            'alasan.required' => 'Silakan pilih atau isi alasan pembatalan pesanan.',
        ]);

        $order->batalkan('Dibatalkan oleh pembeli: ' . $validated['alasan']);

        return redirect()->route('pesanan.show', $order->kode)
            ->with('success', 'Pesanan berhasil dibatalkan dan stok produk telah dikembalikan ke katalog.');
    }

    /**
     * Konfirmasi pesanan telah diterima oleh pembeli.
     */
    public function terima(Request $request, string $kode): RedirectResponse
    {
        $user = Auth::user();

        if (!$user->isPembeli()) {
            return redirect()->route('home')
                ->with('error', 'Gunakan akun pembeli untuk mengonfirmasi penerimaan barang.');
        }

        $order = Order::where('kode', $kode)->firstOrFail();

        if ($order->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk pesanan ini.');
        }

        if ($order->status !== 'dikirim') {
            return redirect()->route('pesanan.show', $order->kode)
                ->with('error', 'Pesanan belum dalam status dikirim.');
        }

        $order->update([
            'status' => 'selesai',
            'selesai_pada' => now(),
        ]);

        return redirect()->route('pesanan.show', $order->kode)
            ->with('success', 'Terima kasih! Pesanan Anda telah selesai dan dikonfirmasi telah diterima.');
    }
}
