<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    /**
     * Tampilkan riwayat pesanan milik pembeli yang login (/pesanan)
     */
    public function index()
    {
        $user = Auth::user();

        if (!$user->isPembeli()) {
            return redirect()->route('home')
                ->with('error', 'Gunakan akun pembeli untuk melihat riwayat pesanan.');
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
    public function show($kode)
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

        return view('pesanan.show', compact('order'));
    }

    /**
     * Simulasi pembayaran instan untuk pesanan (khusus demonstrasi C6)
     */
    public function bayar($kode)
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

        if ($order->status !== 'menunggu_bayar') {
            return redirect()->route('pesanan.show', $order->kode)
                ->with('info', 'Pesanan ini sudah dibayar atau tidak dalam status menunggu pembayaran.');
        }

        $order->update([
            'status' => 'dikemas',
            'dibayar_pada' => now(),
        ]);

        return redirect()->route('pesanan.show', $order->kode)
            ->with('success', 'Pembayaran (simulasi) berhasil diverifikasi! Status pesanan kini dikemas oleh mitra UMKM.');
    }
}
