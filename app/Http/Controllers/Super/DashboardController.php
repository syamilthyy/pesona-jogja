<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\UmkmProfile;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan ringkasan metrik platform keseluruhan dan sorotan konfigurasi multi-daerah.
     */
    public function index(): View
    {
        $metrics = [
            'totalUsers' => User::count(),
            'totalPembeli' => User::where('role', 'pembeli')->count(),
            'totalPenjual' => User::where('role', 'penjual')->count(),
            'totalAdmin' => User::where('role', 'admin')->count(),
            'totalSuperAdmin' => User::where('role', 'super_admin')->count(),
            'totalUmkm' => UmkmProfile::count(),
            'totalProduk' => Product::count(),
            'totalPesanan' => Order::count(),
            'totalGmv' => Order::where('status', '!=', 'dibatalkan')->sum('total'),
            'totalSubsidi' => Order::where('status', '!=', 'dibatalkan')->sum('subsidi_ongkir'),
        ];

        // Sorotan Konfigurasi Multi-Daerah Aktif dari config/daerah.php
        $configDaerah = [
            'nama_platform' => config('daerah.nama_platform'),
            'daerah' => config('daerah.daerah'),
            'dinas' => config('daerah.dinas'),
            'sponsor' => config('daerah.sponsor'),
            'subsidi_persen' => config('daerah.subsidi_persen'),
            'zona' => config('daerah.zona', []),
            'kontak_dinas' => config('daerah.kontak_dinas', []),
        ];

        return view('super.dashboard', compact('metrics', 'configDaerah'));
    }
}
