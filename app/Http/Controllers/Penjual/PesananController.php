<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PesananController extends Controller
{
    /**
     * Tampilkan daftar pesanan yang berisi produk milik UMKM penjual.
     */
    public function index(Request $request): View
    {
        $umkm = Auth::user()->umkmProfile;

        if (!$umkm) {
            abort(403, 'Profil UMKM tidak ditemukan.');
        }

        $query = Order::whereHas('items', function ($q) use ($umkm) {
            $q->where('umkm_profile_id', $umkm->id);
        })->with([
            'items' => function ($q) use ($umkm) {
                $q->where('umkm_profile_id', $umkm->id);
            },
            'user'
        ]);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('kode', 'like', "%{$keyword}%")
                  ->orWhere('nama_penerima', 'like', "%{$keyword}%")
                  ->orWhere('telepon', 'like', "%{$keyword}%");
            });
        }

        $orders = $query->latest('id')->paginate(10)->withQueryString();

        return view('penjual.pesanan.index', compact('orders', 'umkm'));
    }

    /**
     * Tampilkan detail pesanan.
     */
    public function show(int $id): View
    {
        $umkm = Auth::user()->umkmProfile;

        if (!$umkm) {
            abort(403, 'Profil UMKM tidak ditemukan.');
        }

        $order = Order::with(['items.product', 'user'])->findOrFail($id);

        // Validasi hak akses: Order harus memiliki setidaknya satu item milik UMKM ini
        $hasItem = $order->items->contains('umkm_profile_id', $umkm->id);
        if (!$hasItem) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat pesanan ini.');
        }

        // Filter item khusus milik UMKM penjual
        $umkmItems = $order->items->where('umkm_profile_id', $umkm->id);
        $umkmSubtotal = $umkmItems->sum(function ($item) {
            return $item->harga * $item->qty;
        });

        return view('penjual.pesanan.show', compact('order', 'umkm', 'umkmItems', 'umkmSubtotal'));
    }

    /**
     * Perbarui status alur pesanan (dikemas -> dikirim [wajib kurir & resi] -> selesai).
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $umkm = Auth::user()->umkmProfile;

        if (!$umkm) {
            abort(403, 'Profil UMKM tidak ditemukan.');
        }

        $order = Order::with('items')->findOrFail($id);

        // Validasi kepemilikan pesanan
        $hasItem = $order->items->contains('umkm_profile_id', $umkm->id);
        if (!$hasItem) {
            abort(403, 'Anda tidak memiliki hak akses untuk memperbarui pesanan ini.');
        }

        $rules = [
            'status' => ['required', 'in:dikemas,dikirim,selesai'],
        ];

        // Jika mengubah status menjadi dikirim, wajib isi ekspedisi kurir & nomor resi
        if ($request->status === 'dikirim') {
            $rules['kurir'] = ['required', 'string', 'max:50'];
            $rules['no_resi'] = ['required', 'string', 'min:5', 'max:100'];
        }

        $request->validate($rules, [
            'status.required' => 'Status pesanan wajib dipilih.',
            'status.in' => 'Status pesanan yang dipilih tidak valid.',
            'kurir.required' => 'Nama ekspedisi/kurir wajib diisi saat pesanan dikirim.',
            'no_resi.required' => 'Nomor resi pengiriman wajib diisi saat pesanan dikirim.',
            'no_resi.min' => 'Nomor resi pengiriman minimal 5 karakter.',
        ]);

        $targetStatus = $request->status;
        $currentStatus = $order->status;

        // Validasi alur urutan status:
        if ($currentStatus === 'menunggu_bayar') {
            return back()->with('error', 'Pesanan masih menunggu pembayaran dari pembeli sebelum dapat diproses.');
        }

        if ($currentStatus === 'dibatalkan') {
            return back()->with('error', 'Pesanan telah dibatalkan dan statusnya tidak dapat diubah.');
        }

        if ($currentStatus === 'selesai') {
            return back()->with('info', 'Pesanan ini sudah selesai.');
        }

        if ($currentStatus === 'dikemas' && $targetStatus === 'selesai') {
            return back()->with('error', 'Pesanan yang sedang dikemas harus dikirim terlebih dahulu sebelum dapat diselesaikan.');
        }

        if ($currentStatus === 'dikemas' && $targetStatus !== 'dikirim') {
            return back()->with('error', 'Pesanan yang sedang dikemas hanya dapat diubah statusnya menjadi dikirim.');
        }

        if ($currentStatus === 'dikirim' && $targetStatus !== 'selesai') {
            return back()->with('error', 'Pesanan yang sedang dalam pengiriman hanya dapat diubah statusnya menjadi selesai.');
        }

        $order->status = $targetStatus;

        if ($targetStatus === 'dikirim') {
            $order->kurir = $request->kurir;
            $order->no_resi = $request->no_resi;
        }

        if ($targetStatus === 'selesai') {
            $order->selesai_pada = now();
        }

        $order->save();

        $statusLabels = [
            'dikemas' => 'Dikemas',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
        ];

        return back()->with('success', 'Status pesanan berhasil diperbarui menjadi "' . ($statusLabels[$targetStatus] ?? $targetStatus) . '".');
    }

    /**
     * Batalkan pesanan oleh penjual (hanya saat menunggu_bayar atau dikemas).
     */
    public function batal(Request $request, int $id): RedirectResponse
    {
        $umkm = Auth::user()->umkmProfile;

        if (!$umkm) {
            abort(403, 'Profil UMKM tidak ditemukan.');
        }

        $order = Order::with('items')->findOrFail($id);

        $hasItem = $order->items->contains('umkm_profile_id', $umkm->id);
        if (!$hasItem) {
            abort(403, 'Anda tidak memiliki hak akses untuk membatalkan pesanan ini.');
        }

        if (!in_array($order->status, ['menunggu_bayar', 'dikemas'], true)) {
            return back()->with('error', 'Pesanan yang sudah dalam pengiriman atau selesai tidak dapat dibatalkan.');
        }

        $validated = $request->validate([
            'alasan' => ['required', 'string', 'max:255'],
        ], [
            'alasan.required' => 'Alasan pembatalan pesanan wajib diisi oleh penjual.',
        ]);

        $order->batalkan("Dibatalkan oleh penjual ({$umkm->nama_usaha}): " . $validated['alasan']);

        return back()->with('success', 'Pesanan berhasil dibatalkan dan stok produk telah dikembalikan ke katalog toko.');
    }
}
