<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Beranda Publik
Route::get('/', function () {
    return view('welcome');
})->name('home');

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

// Rute dasbor sementara (diproteksi role, tidak ditautkan di beranda)
Route::middleware(['auth', 'role:penjual'])->prefix('penjual')->name('penjual.')->group(function () {
    Route::get('/dasbor', function () {
        return view('dashboard.penjual');
    })->name('dashboard');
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
