<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\UmkmProfile;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan ringkasan metrik statistik daerah untuk Admin Dinas.
     */
    public function index(): View
    {
        $totalUmkmTerkurasi = UmkmProfile::where('is_curated', true)->count();
        $totalUmkm = UmkmProfile::count();
        $totalProdukAktif = Product::where('is_active', true)->count();
        $totalProdukNonaktif = Product::where('is_active', false)->count();
        $totalPesanan = Order::count();
        $totalSubsidiDisalurkan = Order::where('status', '!=', 'dibatalkan')->sum('subsidi_ongkir');

        // 5 Pesanan Masuk Terbaru di Daerah
        $pesananTerbaru = Order::with('user')
            ->latest('id')
            ->take(5)
            ->get();

        // 5 Produk Terbaru untuk Pemantauan Kurasi
        $produkTerbaru = Product::with(['umkmProfile', 'category'])
            ->latest('id')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUmkmTerkurasi',
            'totalUmkm',
            'totalProdukAktif',
            'totalProdukNonaktif',
            'totalPesanan',
            'totalSubsidiDisalurkan',
            'pesananTerbaru',
            'produkTerbaru'
        ));
    }
}
