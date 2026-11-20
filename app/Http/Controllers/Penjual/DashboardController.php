<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $umkm = $user->umkmProfile;

        if (!$umkm) {
            abort(403, 'Profil UMKM tidak ditemukan untuk akun ini.');
        }

        // Metrik Ringkas
        $totalProduk = Product::where('umkm_profile_id', $umkm->id)->count();
        $produkAktif = Product::where('umkm_profile_id', $umkm->id)->where('is_active', true)->count();
        
        // Pesanan yang mengandung produk UMKM ini
        $baseOrderQuery = Order::whereHas('items', function ($query) use ($umkm) {
            $query->where('umkm_profile_id', $umkm->id);
        });

        // Pesanan yang perlu diproses (status 'dikemas' setelah pembeli melakukan pembayaran)
        $pesananPerluDiproses = (clone $baseOrderQuery)->where('status', 'dikemas')->count();
        $pesananMenungguBayar = (clone $baseOrderQuery)->where('status', 'menunggu_bayar')->count();
        $pesananSelesai = (clone $baseOrderQuery)->where('status', 'selesai')->count();

        // 5 Pesanan terbaru yang masuk
        $pesananTerbaru = (clone $baseOrderQuery)
            ->with(['items' => function ($q) use ($umkm) {
                $q->where('umkm_profile_id', $umkm->id);
            }, 'user'])
            ->latest('id')
            ->take(5)
            ->get();

        return view('penjual.dashboard', compact(
            'umkm',
            'totalProduk',
            'produkAktif',
            'pesananPerluDiproses',
            'pesananMenungguBayar',
            'pesananSelesai',
            'pesananTerbaru'
        ));
    }
}
