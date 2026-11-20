<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Penjual\DashboardController as PenjualDashboardController;
use App\Http\Controllers\Penjual\PesananController as PenjualPesananController;
use App\Http\Controllers\Penjual\ProdukController as PenjualProdukController;
use App\Http\Controllers\Penjual\ProfilController as PenjualProfilController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProdukController;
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

// Riwayat & Detail Pesanan (Khusus Pengguna Login)
Route::middleware('auth')->group(function () {
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{kode}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{kode}/bayar', [PesananController::class, 'bayar'])->name('pesanan.bayar');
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

    // Pesanan Masuk & Pengelolaan Status
    Route::get('/pesanan', [PenjualPesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{id}', [PenjualPesananController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{id}/status', [PenjualPesananController::class, 'updateStatus'])->name('pesanan.update-status');

    // Pengelolaan Profil UMKM
    Route::get('/profil', [PenjualProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil', [PenjualProfilController::class, 'update'])->name('profil.update');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dasbor', function () {
        return view('dashboard.admin');
    })->name('dashboard');
});

Route::middleware(['auth', 'role:super_admin'])->prefix('super')->name('super.')->group(function () {
    Route::get('/dasbor', function () {
        return view('dashboard.super');
    })->name('dashboard');
});
