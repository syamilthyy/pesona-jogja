<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\UmkmProfile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TahapEmpatTest extends TestCase
{
    protected User $penjual1;
    protected UmkmProfile $umkm1;
    protected User $penjual2;
    protected UmkmProfile $umkm2;
    protected User $pembeli;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        // Bersihkan produk dan pesanan sementara sisa pengujian
        Product::whereNotIn('slug', [
            'kain-batik-tulis-kawung',
            'kemeja-batik-cap',
            'syal-batik',
            'blangkon',
            'batik-parang',
            'batik-semen-rama',
            'batik-nitik',
            'batik-truntum',
            'cincin-perak-filigri-kotagede',
            'vas-gerabah-kasongan',
            'wayang-kulit-mini',
            'tas-anyaman-mendong',
            'bakpia-pathok-isi-20',
            'gudeg-kaleng',
            'geplak-bantul',
            'yangko',
        ])->delete();

        // Akun penjual 1: Griya Batik Sekar
        $this->penjual1 = User::where('email', 'penjual@pesonajogja.test')->firstOrFail();
        $this->umkm1 = $this->penjual1->umkmProfile;

        // Akun penjual 2: Perak Arum
        $this->penjual2 = User::where('email', 'penjual2@pesonajogja.test')->firstOrFail();
        $this->umkm2 = $this->penjual2->umkmProfile;

        // Akun pembeli
        $this->pembeli = User::where('email', 'pembeli@pesonajogja.test')->firstOrFail();

        // Kategori
        $this->category = Category::firstOrFail();
    }

    public function test_tamu_dan_pembeli_dilarang_mengakses_area_penjual(): void
    {
        // 1. Tamu diarahkan ke /masuk
        $responseGuest = $this->get('/penjual/dasbor');
        $responseGuest->assertRedirect('/masuk');

        // 2. Pembeli mendapat 403 Forbidden
        $responsePembeli = $this->actingAs($this->pembeli)->get('/penjual/dasbor');
        $responsePembeli->assertStatus(403);
    }

    public function test_penjual_dapat_mengakses_dasbor_ringkas_dengan_metrik_tokonya(): void
    {
        $response = $this->actingAs($this->penjual1)->get('/penjual/dasbor');

        $response->assertStatus(200);
        $response->assertSee('Dasbor Toko ' . $this->umkm1->nama_usaha);
        $response->assertSee('Total Produk');
        $response->assertSee('Produk Aktif');
        $response->assertSee('Perlu Dikemas');
        $response->assertSee('Pesanan Selesai');
    }

    public function test_daftar_produk_hanya_menampilkan_produk_milik_umkm_penjual_yang_login(): void
    {
        // Buat produk milik penjual 1
        $produk1 = Product::create([
            'umkm_profile_id' => $this->umkm1->id,
            'category_id' => $this->category->id,
            'nama' => 'Produk Spesial Griya Sekar ' . uniqid(),
            'slug' => 'produk-spesial-griya-sekar-' . uniqid(),
            'deskripsi' => 'Deskripsi produk 1',
            'cerita' => 'Cerita budaya produk 1',
            'harga' => 120000,
            'stok' => 10,
            'berat_gram' => 200,
            'is_active' => true,
        ]);

        // Buat produk milik penjual 2
        $produk2 = Product::create([
            'umkm_profile_id' => $this->umkm2->id,
            'category_id' => $this->category->id,
            'nama' => 'Produk Eksklusif Perak Arum ' . uniqid(),
            'slug' => 'produk-eksklusif-perak-arum-' . uniqid(),
            'deskripsi' => 'Deskripsi produk 2',
            'cerita' => 'Cerita budaya produk 2',
            'harga' => 350000,
            'stok' => 5,
            'berat_gram' => 150,
            'is_active' => true,
        ]);

        // Penjual 1 membuka daftar produk
        $response = $this->actingAs($this->penjual1)->get('/penjual/produk');

        $response->assertStatus(200);
        $response->assertSee($produk1->nama);
        $response->assertDontSee($produk2->nama);
    }

    public function test_penjual_dapat_menambah_produk_baru_dengan_upload_foto(): void
    {
        $fotoFake = UploadedFile::fake()->image('batik-istimewa.jpg', 800, 800)->size(500);

        $response = $this->actingAs($this->penjual1)->post('/penjual/produk', [
            'nama' => 'Kain Batik Tulis Istimewa',
            'category_id' => $this->category->id,
            'harga' => 250000,
            'stok' => 15,
            'berat_gram' => 300,
            'deskripsi' => 'Kain mori berkualitas tinggi dengan pewarnaan soga alam.',
            'cerita' => 'Dibuat dengan teknik canting halus oleh para pengrajin desa.',
            'foto_utama' => $fotoFake,
            'is_active' => '1',
        ]);

        $response->assertRedirect('/penjual/produk');
        $response->assertSessionHas('success');

        $product = Product::where('nama', 'Kain Batik Tulis Istimewa')->latest('id')->first();
        $this->assertNotNull($product);
        $this->assertEquals($this->umkm1->id, $product->umkm_profile_id);
        $this->assertEquals('kain-batik-tulis-istimewa', $product->slug);
        $this->assertNotNull($product->foto_utama);

        // Pastikan foto tersimpan di disk public storage
        Storage::disk('public')->assertExists('products/' . $product->foto_utama);
    }

    public function test_validasi_tambah_produk_bahasa_indonesia(): void
    {
        $response = $this->actingAs($this->penjual1)->post('/penjual/produk', [
            'nama' => '',
            'category_id' => '',
            'harga' => -100,
            'stok' => -5,
            'berat_gram' => 0,
            'deskripsi' => '',
            'cerita' => '',
        ]);

        $response->assertSessionHasErrors([
            'nama' => 'Nama produk wajib diisi.',
            'category_id' => 'Kategori produk wajib dipilih.',
            'harga' => 'Harga produk minimal Rp500.',
            'stok' => 'Stok produk tidak boleh bernilai negatif.',
            'berat_gram' => 'Berat produk minimal 1 gram.',
            'deskripsi' => 'Deskripsi produk wajib diisi.',
            'cerita' => 'Cerita di balik karya wajib diisi untuk narasi budaya daerah.',
        ]);
    }

    public function test_penjual_dilarang_mengubah_atau_menghapus_produk_milik_umkm_lain(): void
    {
        // Produk milik UMKM 2
        $produk2 = Product::create([
            'umkm_profile_id' => $this->umkm2->id,
            'category_id' => $this->category->id,
            'nama' => 'Gelang Perak Kotagede ' . uniqid(),
            'slug' => 'gelang-perak-kotagede-' . uniqid(),
            'deskripsi' => 'Gelang filigri murni perak',
            'cerita' => 'Ditempa oleh empu perak Kotagede',
            'harga' => 450000,
            'stok' => 8,
            'berat_gram' => 50,
            'is_active' => true,
        ]);

        // Penjual 1 mencoba membuka halaman ubah produk milik penjual 2
        $responseEdit = $this->actingAs($this->penjual1)->get("/penjual/produk/{$produk2->id}/ubah");
        $responseEdit->assertStatus(403);

        // Penjual 1 mencoba mengirim request update ke produk milik penjual 2
        $responseUpdate = $this->actingAs($this->penjual1)->put("/penjual/produk/{$produk2->id}", [
            'nama' => 'Nama Dibajak',
            'category_id' => $this->category->id,
            'harga' => 10000,
            'stok' => 1,
            'berat_gram' => 10,
            'deskripsi' => 'Deskripsi bajakan',
            'cerita' => 'Cerita bajakan',
        ]);
        $responseUpdate->assertStatus(403);

        // Penjual 1 mencoba menghapus produk milik penjual 2
        $responseDelete = $this->actingAs($this->penjual1)->delete("/penjual/produk/{$produk2->id}");
        $responseDelete->assertStatus(403);

        // Pastikan data produk 2 tidak berubah di database
        $produk2->refresh();
        $this->assertNotEquals('Nama Dibajak', $produk2->nama);
    }

    public function test_penjual_dapat_memperbarui_dan_menghapus_produk_miliknya(): void
    {
        $product = Product::create([
            'umkm_profile_id' => $this->umkm1->id,
            'category_id' => $this->category->id,
            'nama' => 'Produk Awal Sekar ' . uniqid(),
            'slug' => 'produk-awal-sekar-' . uniqid(),
            'deskripsi' => 'Deskripsi lama',
            'cerita' => 'Cerita lama',
            'harga' => 100000,
            'stok' => 10,
            'berat_gram' => 200,
            'is_active' => true,
        ]);

        // Form edit dapat dibuka
        $responseEdit = $this->actingAs($this->penjual1)->get("/penjual/produk/{$product->id}/ubah");
        $responseEdit->assertStatus(200);
        $responseEdit->assertSee($product->nama);

        // Update berhasil
        $responseUpdate = $this->actingAs($this->penjual1)->put("/penjual/produk/{$product->id}", [
            'nama' => 'Produk Hasil Pembaruan',
            'category_id' => $this->category->id,
            'harga' => 150000,
            'stok' => 25,
            'berat_gram' => 250,
            'deskripsi' => 'Deskripsi baru yang lebih lengkap.',
            'cerita' => 'Cerita budaya baru yang diperkaya.',
            'is_active' => '1',
        ]);

        $responseUpdate->assertRedirect('/penjual/produk');
        $product->refresh();
        $this->assertEquals('Produk Hasil Pembaruan', $product->nama);
        $this->assertEquals(150000, $product->harga);
        $this->assertEquals(25, $product->stok);

        // Hapus produk
        $responseDelete = $this->actingAs($this->penjual1)->delete("/penjual/produk/{$product->id}");
        $responseDelete->assertRedirect('/penjual/produk');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_pesanan_masuk_hanya_menampilkan_order_yang_memuat_produk_umkm_terkait(): void
    {
        // Buat pesanan berisi produk UMKM 1
        $order1 = Order::create([
            'kode' => 'PJ-' . date('Ymd') . '-UMK1',
            'user_id' => $this->pembeli->id,
            'nama_penerima' => 'Pembeli Pesanan Satu',
            'telepon' => '08121111111',
            'alamat' => 'Sleman, DIY',
            'zona_kirim' => 'Pulau Jawa',
            'subtotal' => 100000,
            'ongkir' => 20000,
            'subsidi_ongkir' => 10000,
            'total' => 110000,
            'status' => 'dikemas',
            'dibayar_pada' => now(),
        ]);
        OrderItem::create([
            'order_id' => $order1->id,
            'umkm_profile_id' => $this->umkm1->id,
            'nama_produk' => 'Kain Sekar Bantul',
            'harga' => 100000,
            'qty' => 1,
        ]);

        // Buat pesanan berisi produk UMKM 2 saja
        $order2 = Order::create([
            'kode' => 'PJ-' . date('Ymd') . '-UMK2',
            'user_id' => $this->pembeli->id,
            'nama_penerima' => 'Pembeli Pesanan Dua',
            'telepon' => '08122222222',
            'alamat' => 'Kotagede, DIY',
            'zona_kirim' => 'Pulau Jawa',
            'subtotal' => 200000,
            'ongkir' => 20000,
            'subsidi_ongkir' => 10000,
            'total' => 210000,
            'status' => 'dikemas',
            'dibayar_pada' => now(),
        ]);
        OrderItem::create([
            'order_id' => $order2->id,
            'umkm_profile_id' => $this->umkm2->id,
            'nama_produk' => 'Bros Perak Kotagede',
            'harga' => 200000,
            'qty' => 1,
        ]);

        // Penjual 1 melihat pesanan
        $response = $this->actingAs($this->penjual1)->get('/penjual/pesanan');
        $response->assertStatus(200);
        $response->assertSee($order1->kode);
        $response->assertDontSee($order2->kode);

        // Penjual 1 dilarang melihat detail pesanan 2
        $responseShowForbidden = $this->actingAs($this->penjual1)->get("/penjual/pesanan/{$order2->id}");
        $responseShowForbidden->assertStatus(403);

        // Penjual 1 diizinkan melihat detail pesanannya sendiri
        $responseShowAllowed = $this->actingAs($this->penjual1)->get("/penjual/pesanan/{$order1->id}");
        $responseShowAllowed->assertStatus(200);
        $responseShowAllowed->assertSee($order1->kode);
        $responseShowAllowed->assertSee('Kain Sekar Bantul');
    }

    public function test_alur_transisi_status_pesanan_dikemas_ke_dikirim_lalu_selesai(): void
    {
        $order = Order::create([
            'kode' => 'PJ-' . date('Ymd') . '-FLOW',
            'user_id' => $this->pembeli->id,
            'nama_penerima' => 'Alur Test Penerima',
            'telepon' => '08123333333',
            'alamat' => 'Bantul, DIY',
            'zona_kirim' => 'Pulau Jawa',
            'subtotal' => 80000,
            'ongkir' => 20000,
            'subsidi_ongkir' => 10000,
            'total' => 90000,
            'status' => 'dikemas',
            'dibayar_pada' => now(),
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'umkm_profile_id' => $this->umkm1->id,
            'nama_produk' => 'Syal Batik Lembut',
            'harga' => 80000,
            'qty' => 1,
        ]);

        // 1. Dari dikemas coba loncat ke selesai (harus ditolak)
        $responseJump = $this->actingAs($this->penjual1)->patch("/penjual/pesanan/{$order->id}/status", [
            'status' => 'selesai',
        ]);
        $responseJump->assertSessionHas('error');
        $order->refresh();
        $this->assertEquals('dikemas', $order->status);

        // 2. Dari dikemas ubah ke dikirim (berhasil)
        $responseShip = $this->actingAs($this->penjual1)->patch("/penjual/pesanan/{$order->id}/status", [
            'status' => 'dikirim',
            'kurir' => 'JNE Express',
            'no_resi' => 'JNE12345678',
        ]);
        $responseShip->assertSessionHas('success');
        $order->refresh();
        $this->assertEquals('dikirim', $order->status);

        // 3. Dari dikirim ubah ke selesai (berhasil)
        $responseComplete = $this->actingAs($this->penjual1)->patch("/penjual/pesanan/{$order->id}/status", [
            'status' => 'selesai',
        ]);
        $responseComplete->assertSessionHas('success');
        $order->refresh();
        $this->assertEquals('selesai', $order->status);
    }

    public function test_penjual_dapat_memperbarui_profil_umkm_dan_unggah_logo(): void
    {
        $responsePage = $this->actingAs($this->penjual1)->get('/penjual/profil');
        $responsePage->assertStatus(200);
        $responsePage->assertSee($this->umkm1->nama_usaha);

        $fakeLogo = UploadedFile::fake()->image('logo-sekar.png', 400, 400)->size(300);

        $responseUpdate = $this->actingAs($this->penjual1)->put('/penjual/profil', [
            'nama_usaha' => 'Griya Batik Sekar Asli Bantul',
            'wilayah' => 'Bantul Barat',
            'alamat' => 'Jl. Imogiri Timur Km. 10, Bantul',
            'deskripsi' => 'Produsen batik tulis dan cap terkemuka dengan teknik pewarnaan ramah lingkungan.',
            'logo' => $fakeLogo,
        ]);

        $responseUpdate->assertRedirect('/penjual/profil');
        $responseUpdate->assertSessionHas('success');

        $this->umkm1->refresh();
        $this->assertEquals('Griya Batik Sekar Asli Bantul', $this->umkm1->nama_usaha);
        $this->assertEquals('Bantul Barat', $this->umkm1->wilayah);
        $this->assertNotNull($this->umkm1->logo_path);

        // Pastikan logo tersimpan di disk public storage
        Storage::disk('public')->assertExists('logos/' . $this->umkm1->logo_path);

        // Kembalikan nama profil UMKM agar pengujian lain tetap konsisten
        $this->umkm1->update([
            'nama_usaha' => 'Griya Batik Sekar',
            'wilayah' => 'Bantul',
            'alamat' => 'Jl. Imogiri Timur Km. 8, Bantul, D.I. Yogyakarta',
            'deskripsi' => 'Sentra pembuatan kain batik tulis dan cap tradisional khas Yogyakarta dengan bahan mori pilihan dan pewarnaan alami.',
            'logo_path' => null,
        ]);
    }
}
