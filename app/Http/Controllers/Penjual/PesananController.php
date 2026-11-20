<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    /**
     * Tampilkan daftar pesanan yang berisi produk milik UMKM penjual.
     */
    public function index(Request $request)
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
    public function show($id)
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
     * Perbarui status alur pesanan (dikemas -> dikirim -> selesai).
     */
    public function updateStatus(Request $request, $id)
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

        $request->validate([
            'status' => ['required', 'in:dikemas,dikirim,selesai'],
        ], [
            'status.required' => 'Status pesanan wajib dipilih.',
            'status.in' => 'Status pesanan yang dipilih tidak valid.',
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
        $order->save();

        $statusLabels = [
            'dikemas' => 'Dikemas',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
        ];

        return back()->with('success', 'Status pesanan berhasil diperbarui menjadi "' . ($statusLabels[$targetStatus] ?? $targetStatus) . '".');
    }
}
