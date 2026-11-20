<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;
use App\Http\Controllers\Admin\UmkmController as AdminUmkmController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Penjual\DashboardController as PenjualDashboardController;
use App\Http\Controllers\Penjual\PesananController as PenjualPesananController;
use App\Http\Controllers\Penjual\ProdukController as PenjualProdukController;
use App\Http\Controllers\Penjual\ProfilController as PenjualProfilController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\QrisPaymentController;
use App\Http\Controllers\Super\DaerahController as SuperDaerahController;
use App\Http\Controllers\Super\DashboardController as SuperDashboardController;
use App\Http\Controllers\Super\PenggunaController as SuperPenggunaController;
use App\Http\Controllers\UmkmController;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Beranda Publik
Route::get('/', function () {
    $produkPilihan = Product::query()
        ->active()
        ->with(['category', 'umkmProfile'])
        ->latest('id')
        ->take(8)
        ->get();

    $categories = Category::withCount(['products' => function ($q) {
        $q->active();
    }])->get();

    return view('welcome', compact('produkPilihan', 'categories'));
})->name('home');

// Katalog & Detail Produk
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/{slug}', [ProdukController::class, 'show'])->name('produk.show');

// Profil UMKM
Route::get('/umkm/{id}', [UmkmController::class, 'show'])->name('umkm.show');

// Keranjang Belanja (Publik/Tamu & Pengguna Login)
Route::get('/keranjang', [CartController::class, 'index'])->name('keranjang.index');
Route::post('/keranjang', [CartController::class, 'store'])->name('keranjang.store');
Route::patch('/keranjang/{productId}', [CartController::class, 'update'])->name('keranjang.update');
Route::delete('/keranjang/{productId}', [CartController::class, 'destroy'])->name('keranjang.destroy');

// Checkout Pembayaran (Validasi Tamu & Role Pembeli)
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

// Simulasi Pembayaran QRIS Lintas Perangkat (Publik via HP / Scan Kamera)
Route::get('/bayar-qris/{kode}/{token}', [QrisPaymentController::class, 'show'])->name('qris.bayar');
Route::post('/bayar-qris/{kode}/{token}', [QrisPaymentController::class, 'bayar'])->name('qris.bayar.post');

// Polling Status Pesanan Real-time (JSON untuk laptop tanpa refresh)
Route::get('/pesanan/{kode}/status', [PesananController::class, 'status'])->name('pesanan.status');

// Buku Alamat, Riwayat & Detail Pesanan (Khusus Pengguna Login)
Route::middleware('auth')->group(function () {
    // Pengelolaan Alamat Pengiriman Pembeli
    Route::get('/alamat', [AddressController::class, 'index'])->name('alamat.index');
    Route::post('/alamat', [AddressController::class, 'store'])->name('alamat.store');
    Route::put('/alamat/{id}', [AddressController::class, 'update'])->name('alamat.update');
    Route::patch('/alamat/{id}/utama', [AddressController::class, 'setUtama'])->name('alamat.utama');
    Route::delete('/alamat/{id}', [AddressController::class, 'destroy'])->name('alamat.destroy');
    Route::get('/api/wilayah/kota', [AddressController::class, 'getKota'])->name('wilayah.kota');
    Route::get('/api/wilayah/ongkir', [AddressController::class, 'hitungOngkir'])->name('wilayah.ongkir');

    // Riwayat & Aksi Siklus Pesanan Pembeli
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{kode}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{kode}/bayar', [PesananController::class, 'bayar'])->name('pesanan.bayar');
    Route::post('/pesanan/{kode}/batal', [PesananController::class, 'batal'])->name('pesanan.batal');
    Route::post('/pesanan/{kode}/terima', [PesananController::class, 'terima'])->name('pesanan.terima');
});

// Halaman Informasi Kemitraan UMKM (Statis)
Route::get('/mitra', function () {
    return view('mitra');
})->name('mitra');

// Autentikasi Pengguna
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});

Route::post('/keluar', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rute Dasbor & Manajemen Penjual (Tahap 4)
Route::middleware(['auth', 'role:penjual'])->prefix('penjual')->name('penjual.')->group(function () {
    Route::get('/dasbor', [PenjualDashboardController::class, 'index'])->name('dashboard');

    // CRUD Produk UMKM Penjual
    Route::get('/produk', [PenjualProdukController::class, 'index'])->name('produk.index');
    Route::get('/produk/tambah', [PenjualProdukController::class, 'create'])->name('produk.create');
    Route::post('/produk', [PenjualProdukController::class, 'store'])->name('produk.store');
    Route::get('/produk/{id}/ubah', [PenjualProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{id}', [PenjualProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{id}', [PenjualProdukController::class, 'destroy'])->name('produk.destroy');

    // Pesanan Masuk, Pengelolaan Status, & Pembatalan Penjual
    Route::get('/pesanan', [PenjualPesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{id}', [PenjualPesananController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{id}/status', [PenjualPesananController::class, 'updateStatus'])->name('pesanan.update-status');
    Route::post('/pesanan/{id}/batal', [PenjualPesananController::class, 'batal'])->name('pesanan.batal');

    // Pengelolaan Profil UMKM
    Route::get('/profil', [PenjualProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil', [PenjualProfilController::class, 'update'])->name('profil.update');
});

// Rute Dasbor & Kurasi Admin Daerah / Dinas (Tahap 5)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dasbor', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Pengawasan Profil UMKM Terdaftar
    Route::get('/umkm', [AdminUmkmController::class, 'index'])->name('umkm.index');

    // Kurasi Produk (Aktifkan / Nonaktifkan dari Katalog Publik)
    Route::get('/produk', [AdminProdukController::class, 'index'])->name('produk.index');
    Route::patch('/produk/{id}/toggle', [AdminProdukController::class, 'toggle'])->name('produk.toggle');

    // Pemantauan Transaksi Pesanan & Subsidi Ongkir (Read-Only)
    Route::get('/pesanan', [AdminPesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{id}', [AdminPesananController::class, 'show'])->name('pesanan.show');

    // Pengelolaan Kategori Produk
    Route::get('/kategori', [AdminKategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [AdminKategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{id}', [AdminKategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id}', [AdminKategoriController::class, 'destroy'])->name('kategori.destroy');
});

// Rute Dasbor & Manajemen Super Admin Platform (Tahap 5)
Route::middleware(['auth', 'role:super_admin'])->prefix('super')->name('super.')->group(function () {
    Route::get('/dasbor', [SuperDashboardController::class, 'index'])->name('dashboard');

    // Manajemen Pengguna & Hak Akses (Role)
    Route::get('/pengguna', [SuperPenggunaController::class, 'index'])->name('pengguna.index');
    Route::patch('/pengguna/{id}/role', [SuperPenggunaController::class, 'updateRole'])->name('pengguna.update-role');

    // Daftar Mitra Daerah Skalabilitas Multi-Daerah (Statis)
    Route::get('/daerah', [SuperDaerahController::class, 'index'])->name('daerah.index');
});
