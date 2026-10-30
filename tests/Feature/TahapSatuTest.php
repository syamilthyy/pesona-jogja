<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class TahapSatuTest extends TestCase
{
    public function test_halaman_beranda_dapat_dibuka_dan_menampilkan_branding()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee(config('daerah.nama_platform'));
        $response->assertSee(config('daerah.daerah'));
        $response->assertSee(config('daerah.dinas'));
        $response->assertSee(config('daerah.sponsor'));
        $response->assertSee('data contoh');

        // Pastikan tombol 'Jadi Mitra UMKM' ada dan 'Status Fondasi Tahap 1' tidak ada
        $response->assertSee('Jadi Mitra UMKM');
        $response->assertDontSee('Status Fondasi Tahap 1');
        $response->assertDontSee('Daftar Sebagai Pembeli');
    }

    public function test_halaman_mitra_dapat_dibuka_dan_menampilkan_informasi_lengkap()
    {
        $response = $this->get('/mitra');

        $response->assertStatus(200);
        $response->assertSee('Bergabung Menjadi Mitra UMKM');
        $response->assertSee(config('daerah.dinas'));
        $response->assertSee(config('daerah.sponsor'));
        $response->assertSee(config('daerah.kontak_dinas.unit'));
        $response->assertSee(config('daerah.kontak_dinas.email'));
    }

    public function test_halaman_masuk_dan_daftar_dapat_dibuka()
    {
        $responseMasuk = $this->get('/masuk');
        $responseMasuk->assertStatus(200);
        $responseMasuk->assertSee('Masuk ke Akun');

        $responseDaftar = $this->get('/daftar');
        $responseDaftar->assertStatus(200);
        $responseDaftar->assertSee('Daftar Pembeli Baru');
    }

    public function test_login_gagal_menampilkan_pesan_bahasa_indonesia()
    {
        $response = $this->from('/masuk')->post('/masuk', [
            'email' => 'pembeli@pesonajogja.test',
            'password' => 'passwordsalah',
        ]);

        $response->assertRedirect('/masuk');
        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    public function test_login_berhasil_semua_role_diarahkan_ke_beranda()
    {
        $response = $this->post('/masuk', [
            'email' => 'pembeli@pesonajogja.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();

        $homeResponse = $this->get('/');
        $homeResponse->assertSee('Budi Santoso');
        $homeResponse->assertSee('Pembeli');
    }

    public function test_registrasi_pembeli_baru_berhasil_dan_role_default_pembeli()
    {
        $uniqueEmail = 'pembelibaru' . time() . '@test.com';

        $response = $this->post('/daftar', [
            'name' => 'Warga Baru Jogja',
            'email' => $uniqueEmail,
            'phone' => '08987654321',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();

        $user = User::where('email', $uniqueEmail)->first();
        $this->assertNotNull($user);
        $this->assertEquals('pembeli', $user->role);
        $this->assertEquals('08987654321', $user->phone);
    }

    public function test_middleware_role_mencegah_akses_tanpa_hak_akses()
    {
        // 1. Guest akses rute penjual diarahkan ke /masuk
        $responseGuest = $this->get('/penjual/dasbor');
        $responseGuest->assertRedirect(route('login'));

        // 2. Pembeli akses rute penjual mendapat 403 Forbidden
        $pembeli = User::where('role', 'pembeli')->first();
        $responsePembeli = $this->actingAs($pembeli)->get('/penjual/dasbor');
        $responsePembeli->assertStatus(403);

        // 3. Penjual akses rute penjual diizinkan (200 OK)
        $penjual = User::where('role', 'penjual')->first();
        $responsePenjual = $this->actingAs($penjual)->get('/penjual/dasbor');
        $responsePenjual->assertStatus(200);
        $responsePenjual->assertSee('Dasbor Penjual');

        // 4. Admin akses rute admin diizinkan (200 OK)
        $admin = User::where('role', 'admin')->first();
        $responseAdmin = $this->actingAs($admin)->get('/admin/dasbor');
        $responseAdmin->assertStatus(200);
        $responseAdmin->assertSee('Dasbor Admin Daerah');

        // 5. Super admin akses rute super diizinkan (200 OK)
        $super = User::where('role', 'super_admin')->first();
        $responseSuper = $this->actingAs($super)->get('/super/dasbor');
        $responseSuper->assertStatus(200);
        $responseSuper->assertSee('Dasbor Super Admin');
    }

    public function test_logout_berhasil_dan_kembali_ke_beranda()
    {
        $user = User::where('role', 'pembeli')->first();

        $response = $this->actingAs($user)->post('/keluar');

        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }
}
