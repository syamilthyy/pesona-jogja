<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Tampilkan formulir masuk (login)
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi masuk pengguna
     */
    public function login(Request $request)
    {
        // Baca keranjang tamu sebelum apapun yang mengubah session
        $guestCart = $request->session()->get('cart', []);

        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid. Masukkan alamat email yang benar.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Gabungkan keranjang tamu ke keranjang akun jika ada
            if (!empty($guestCart)) {
                app(CartService::class)->mergeCartArray($user, $guestCart);
            }

            return redirect()->intended(route('home'))
                ->with('success', "Selamat datang kembali, {$user->name}!");
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'email' => __('auth.failed'),
            ]);
    }

    /**
     * Tampilkan formulir pendaftaran pembeli baru
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.register');
    }

    /**
     * Proses pendaftaran akun pembeli baru
     */
    public function register(Request $request)
    {
        // Baca keranjang tamu sebelum apapun yang mengubah session
        $guestCart = $request->session()->get('cart', []);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid. Masukkan alamat email yang benar.',
            'email.unique' => 'Alamat email ini sudah terdaftar. Silakan gunakan email lain atau masuk ke akun Anda.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal harus terdiri dari :min karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok. Pastikan kedua isian bernilai sama.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'pembeli', // default pembeli
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        // Gabungkan keranjang tamu ke keranjang akun jika ada
        if (!empty($guestCart)) {
            app(CartService::class)->mergeCartArray($user, $guestCart);
        }

        $platform = config('daerah.nama_platform', 'Pesona Jogja');

        return redirect()->intended(route('home'))
            ->with('success', "Pendaftaran berhasil! Selamat datang di {$platform}.");
    }

    /**
     * Proses keluar sistem (logout)
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda telah berhasil keluar dari akun.');
    }
}
