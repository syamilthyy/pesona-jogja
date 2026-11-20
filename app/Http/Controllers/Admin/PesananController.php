<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PesananController extends Controller
{
    /**
     * Tampilkan seluruh pesanan transaksi di daerah (pengawasan dinas, read-only).
     */
    public function index(Request $request): View
    {
        $query = Order::with(['user', 'items.umkmProfile']);

        // Filter Berdasarkan Status
        $status = $request->query('status');
        if ($status && in_array($status, ['menunggu_bayar', 'dikemas', 'dikirim', 'selesai', 'dibatalkan'], true)) {
            $query->where('status', $status);
        }

        // Pencarian Kode Pesanan atau Nama Penerima
        $search = $request->query('q');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                  ->orWhere('nama_penerima', 'like', "%{$search}%")
                  ->orWhere('telepon', 'like', "%{$search}%");
            });
        }

        $orders = $query->latest('id')->paginate(10)->withQueryString();

        return view('admin.pesanan.index', compact('orders', 'status', 'search'));
    }

    /**
     * Tampilkan rincian pesanan dan subsidi logistik secara lengkap (read-only).
     */
    public function show(int $id): View
    {
        $order = Order::with(['user', 'items.product', 'items.umkmProfile'])->findOrFail($id);

        return view('admin.pesanan.show', compact('order'));
    }
}
