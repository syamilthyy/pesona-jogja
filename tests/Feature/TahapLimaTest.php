<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\UmkmProfile;
use App\Models\User;
use Tests\TestCase;

class TahapLimaTest extends TestCase
{
    protected User $pembeli;
    protected User $penjual;
    protected User $admin;
    protected User $superAdmin;
    protected Product $produkUji;
    protected Category $kategoriUji;

    protected function setUp(): void
    {
        parent::setUp();

        $this->pembeli = User::where('email', 'pembeli@pesonajogja.test')->firstOrFail();
        $this->penjual = User::where('email', 'penjual@pesonajogja.test')->firstOrFail();
        $this->admin = User::where('email', 'admin@pesonajogja.test')->firstOrFail();
        $this->superAdmin = User::where('email', 'super@pesonajogja.test')->firstOrFail();

        $this->produkUji = Product::latest('id')->firstOrFail();
        $this->kategoriUji = Category::where('slug', 'batik-dan-tekstil')->firstOrFail();
    }

    /**
     * 1. Pengujian Batas Hak Akses Role ke Area Admin Daerah (/admin/*)
     */
    public function test_batas_akses_role_ke_area_admin_daerah(): void
    {
        // Tamu (guest) diarahkan ke login
        $responseTamu = $this->get('/admin/dasbor');
        $responseTamu->assertRedirect('/masuk');

        // Pembeli ditolak (403 Forbidden)
        $responsePembeli = $this->actingAs($this->pembeli)->get('/admin/dasbor');
        $responsePembeli->assertStatus(403);

        // Penjual ditolak (403 Forbidden)
        $responsePenjual = $this->actingAs($this->penjual)->get('/admin/dasbor');
        $responsePenjual->assertStatus(403);

        // Admin diizinkan (200 OK)
        $responseAdmin = $this->actingAs($this->admin)->get('/admin/dasbor');
        $responseAdmin->assertStatus(200);
        $responseAdmin->assertSee('Dasbor Admin Daerah');
    }

    /**
     * 2. Pengujian Batas Hak Akses Role ke Area Super Admin (/super/*)
     */
    public function test_batas_akses_role_ke_area_super_admin(): void
    {
        // Tamu (guest) diarahkan ke login
        $responseTamu = $this->get('/super/dasbor');
        $responseTamu->assertRedirect('/masuk');

        // Pembeli ditolak (403 Forbidden)
        $responsePembeli = $this->actingAs($this->pembeli)->get('/super/dasbor');
        $responsePembeli->assertStatus(403);

        // Penjual ditolak (403 Forbidden)
        $responsePenjual = $this->actingAs($this->penjual)->get('/super/dasbor');
        $responsePenjual->assertStatus(403);

        // Admin daerah ditolak (403 Forbidden)
        $responseAdmin = $this->actingAs($this->admin)->get('/super/dasbor');
        $responseAdmin->assertStatus(403);

        // Super Admin diizinkan (200 OK)
        $responseSuper = $this->actingAs($this->superAdmin)->get('/super/dasbor');
        $responseSuper->assertStatus(200);
        $responseSuper->assertSee('Dasbor Super Admin');
    }

    /**
     * 3. Pengujian Dasbor Admin Daerah & Metrik Statistik
     */
    public function test_admin_dapat_melihat_dasbor_statistik_daerah(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/dasbor');

        $response->assertStatus(200);
        $response->assertSee('UMKM Terkurasi');
        $response->assertSee('Katalog Produk');
        $response->assertSee('Total Transaksi');
        $response->assertSee('Subsidi Ongkir');
        $response->assertSee(config('daerah.dinas'));
    }

    /**
     * 4. Pengujian Daftar Profil UMKM Terdaftar
     */
    public function test_admin_dapat_melihat_daftar_umkm(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/umkm');

        $response->assertStatus(200);
        $response->assertSee('Profil UMKM Binaan Daerah');
        $response->assertSee('Griya Batik Sekar');
        $response->assertSee('Perak Arum');
    }

    /**
     * 5. Pengujian Kurasi Produk: Toggle Aktif/Nonaktif & Dampak ke Katalog Publik
     */
    public function test_admin_dapat_toggle_status_produk_dan_berdampak_ke_katalog_publik(): void
    {
        $produk = $this->produkUji;
        $umkmId = $produk->umkm_profile_id;
        $slug = $produk->slug;

        // Pastikan awal produk berstatus aktif
        $produk->update(['is_active' => true]);

        // Verifikasi tampil di beranda, katalog, detail, dan profil UMKM
        $this->get('/')->assertSee($produk->nama);
        $this->get('/produk')->assertSee($produk->nama);
        $this->get("/produk/{$slug}")->assertStatus(200)->assertSee($produk->nama);
        $this->get("/umkm/{$umkmId}")->assertSee($produk->nama);

        // Aksi Admin: Nonaktifkan Produk
        $responseToggle = $this->actingAs($this->admin)->patch("/admin/produk/{$produk->id}/toggle");
        $responseToggle->assertRedirect();
        $responseToggle->assertSessionHas('success');

        $this->assertFalse($produk->fresh()->is_active);

        // Verifikasi PRODUK HILANG dari Katalog Publik:
        // Detail produk mengembalikan 404 Not Found
        $this->get("/produk/{$slug}")->assertStatus(404);
        // Katalog dan profil UMKM tidak lagi memuat produk tersebut
        $this->get('/produk')->assertDontSee($produk->nama);
        $this->get("/umkm/{$umkmId}")->assertDontSee($produk->nama);

        // Aksi Admin: Aktifkan kembali produk
        $responseReactivate = $this->actingAs($this->admin)->patch("/admin/produk/{$produk->id}/toggle");
        $responseReactivate->assertRedirect();
        $this->assertTrue($produk->fresh()->is_active);

        // Produk kembali dapat diakses di detail dan muncul di katalog
        $this->get("/produk/{$slug}")->assertStatus(200)->assertSee($produk->nama);
        $this->get('/produk')->assertSee($produk->nama);
    }

    /**
     * 6. Pengujian Daftar & Detail Pesanan Daerah (Read-Only)
     */
    public function test_admin_dapat_melihat_daftar_dan_detail_pesanan(): void
    {
        // Ambil atau buat satu pesanan contoh
        $order = Order::first();
        if (!$order) {
            $order = Order::create([
                'kode' => 'PJ-' . date('Ymd') . '-9999',
                'user_id' => $this->pembeli->id,
                'nama_penerima' => 'Budi Santoso',
                'telepon' => '081234567890',
                'alamat' => 'Jl. Malioboro No. 12, Yogyakarta',
                'zona_kirim' => 'Pulau Jawa',
                'subtotal' => 450000,
                'ongkir' => 20000,
                'subsidi_ongkir' => 10000,
                'total' => 460000,
                'status' => 'dikemas',
            ]);
        }

        // Akses daftar pesanan
        $responseIndex = $this->actingAs($this->admin)->get('/admin/pesanan');
        $responseIndex->assertStatus(200);
        $responseIndex->assertSee('Seluruh Transaksi Pesanan Daerah');
        $responseIndex->assertSee($order->kode);

        // Akses detail rincian pesanan
        $responseShow = $this->actingAs($this->admin)->get("/admin/pesanan/{$order->id}");
        $responseShow->assertStatus(200);
        $responseShow->assertSee($order->kode);
        $responseShow->assertSee($order->nama_penerima);
        $responseShow->assertSee('Rincian Biaya');
        $responseShow->assertSee('Subsidi Logistik B2G2C');
    }

    /**
     * 7. Pengujian CRUD Kategori Produk & Pencegahan Hapus Kategori Berisi Produk
     */
    public function test_admin_crud_kategori_dan_cegah_hapus_kategori_berisi_produk(): void
    {
        // 1. Tambah kategori baru
        $responseStore = $this->actingAs($this->admin)->post('/admin/kategori', [
            'nama' => 'Kerajinan Kulit Bantul',
        ]);
        $responseStore->assertRedirect(route('admin.kategori.index'));
        $responseStore->assertSessionHas('success');

        $kategoriBaru = Category::where('nama', 'Kerajinan Kulit Bantul')->firstOrFail();
        $this->assertEquals('kerajinan-kulit-bantul', $kategoriBaru->slug);

        // 2. Perbarui nama kategori
        $responseUpdate = $this->actingAs($this->admin)->put("/admin/kategori/{$kategoriBaru->id}", [
            'nama' => 'Kerajinan Kulit Asli Manding',
        ]);
        $responseUpdate->assertRedirect(route('admin.kategori.index'));
        $responseUpdate->assertSessionHas('success');

        $this->assertEquals('Kerajinan Kulit Asli Manding', $kategoriBaru->fresh()->nama);
        $this->assertEquals('kerajinan-kulit-asli-manding', $kategoriBaru->fresh()->slug);

        // 3. Coba hapus kategori yang MEMILIKI PRODUK (harus ditolak)
        $kategoriAdaProduk = Category::has('products')->firstOrFail();
        $responseDeleteFailed = $this->actingAs($this->admin)->delete("/admin/kategori/{$kategoriAdaProduk->id}");
        $responseDeleteFailed->assertRedirect();
        $responseDeleteFailed->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $kategoriAdaProduk->id]);

        // 4. Hapus kategori baru yang MASIH KOSONG (harus diizinkan)
        $responseDeleteSuccess = $this->actingAs($this->admin)->delete("/admin/kategori/{$kategoriBaru->id}");
        $responseDeleteSuccess->assertRedirect(route('admin.kategori.index'));
        $responseDeleteSuccess->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $kategoriBaru->id]);
    }

    /**
     * 8. Pengujian Dasbor Super Admin & Konfigurasi Daerah Aktif
     */
    public function test_super_admin_dapat_melihat_dasbor_ringkasan_dan_sorotan_daerah(): void
    {
        $response = $this->actingAs($this->superAdmin)->get('/super/dasbor');

        $response->assertStatus(200);
        $response->assertSee('Dasbor Pengelola Platform Pusat');
        $response->assertSee(config('daerah.nama_platform'));
        $response->assertSee(config('daerah.daerah'));
        $response->assertSee(config('daerah.dinas'));
        $response->assertSee(config('daerah.sponsor'));
    }

    /**
     * 9. Pengujian Super Admin Ubah Role Pengguna
     */
    public function test_super_admin_dapat_mengubah_role_pengguna(): void
    {
        // Buat user pembeli baru sementara untuk diuji ubah role
        $userUji = User::factory()->create([
            'role' => 'pembeli',
        ]);

        $responseUbahRole = $this->actingAs($this->superAdmin)->patch("/super/pengguna/{$userUji->id}/role", [
            'role' => 'admin',
        ]);

        $responseUbahRole->assertRedirect();
        $responseUbahRole->assertSessionHas('success');
        $this->assertEquals('admin', $userUji->fresh()->role);

        $userUji->delete();
    }

    /**
     * 10. Pengujian Proteksi Keamanan: Super Admin Dicegah Menurunkan Role Akun Sendiri
     */
    public function test_super_admin_dicegah_menurunkan_role_akun_sendiri(): void
    {
        $response = $this->actingAs($this->superAdmin)->patch("/super/pengguna/{$this->superAdmin->id}/role", [
            'role' => 'pembeli',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');

        // Pastikan role tetap super_admin
        $this->assertEquals('super_admin', $this->superAdmin->fresh()->role);
    }

    /**
     * 11. Pengujian Daftar Statis Daerah Mitra Multi-Tenant
     */
    public function test_super_admin_dapat_melihat_daftar_daerah_mitra_statis(): void
    {
        $response = $this->actingAs($this->superAdmin)->get('/super/daerah');

        $response->assertStatus(200);
        $response->assertSee('Daftar Daerah Mitra Platform Multi-Tenant');
        $response->assertSee('DIY');
        $response->assertSee('JPR');
        $response->assertSee('PKL');
        $response->assertSee('Kabupaten Jepara');
        $response->assertSee('Kota Pekalongan');
    }
}
