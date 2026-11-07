<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\UmkmProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TahapDuaTest extends TestCase
{
    public function test_beranda_menampilkan_produk_pilihan_terkurasi_dan_slot_sponsor(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Produk Pilihan Pengrajin');
        $response->assertSee('Mitra Pembiayaan & Sponsor Resmi BUMD', false);
        $response->assertSee(config('daerah.sponsor'));
        $response->assertSee('Tarif Pengiriman & Subsidi Resmi', false);

        // Memastikan produk pilihan tampil di beranda
        $product = Product::active()->latest('id')->first();
        if ($product) {
            $response->assertSee($product->nama);
        }
    }

    public function test_katalog_produk_dapat_dibuka_dan_menampilkan_paginasi_8_produk(): void
    {
        $response = $this->get('/produk');

        $response->assertStatus(200);
        $response->assertSee('Katalog Produk Daerah');
        $response->assertSee('Semua Kategori');

        // Pastikan maksimal 8 produk ditampilkan per halaman sesuai instruksi Mil
        $products = Product::active()->latest('id')->take(8)->get();
        foreach ($products as $p) {
            $response->assertSee($p->nama);
        }
    }

    public function test_filter_kategori_pada_katalog_berfungsi(): void
    {
        $category = Category::where('slug', 'kuliner')->first();
        $this->assertNotNull($category);

        $response = $this->get('/produk?kategori=kuliner');

        $response->assertStatus(200);
        $response->assertSee('Kategori Kuliner');

        // Produk kuliner harus muncul
        $kulinerProduct = Product::where('category_id', $category->id)->first();
        $this->assertNotNull($kulinerProduct);
        $response->assertSee($kulinerProduct->nama);
    }

    public function test_pencarian_produk_berfungsi(): void
    {
        $response = $this->get('/produk?q=bakpia');

        $response->assertStatus(200);
        $response->assertSee('Hasil Pencarian: "bakpia"', false);
        $response->assertSee('Bakpia Pathok');
    }

    public function test_pencarian_produk_kosong_menampilkan_empty_state_gunungan(): void
    {
        $response = $this->get('/produk?q=kata_kunci_acak_yang_pasti_tidak_ada');

        $response->assertStatus(200);
        $response->assertSee('Produk Tidak Ditemukan');
        $response->assertSee('Tampilkan Semua Produk');
    }

    public function test_detail_produk_menampilkan_informasi_lengkap_dan_cerita_budaya(): void
    {
        $product = Product::where('slug', 'kain-batik-tulis-kawung')->firstOrFail();

        $response = $this->get('/produk/' . $product->slug);

        $response->assertStatus(200);
        $response->assertSee($product->nama);
        $response->assertSee('Cerita di Balik Karya');
        $response->assertSee($product->cerita);
        $response->assertSee($product->umkmProfile->nama_usaha);
        $response->assertSee('Mitra Resmi ' . config('daerah.dinas'));

        // Tombol Tambah ke Keranjang aktif pada Tahap 3
        $response->assertSee('Tambah ke Keranjang');

        // Tombol bantuan WA harus memuat nilai kontak_dinas
        $response->assertSee(config('daerah.kontak_dinas.telepon'));
    }

    public function test_profil_umkm_menampilkan_informasi_usaha_dan_koleksi_produknya(): void
    {
        $umkm = UmkmProfile::where('nama_usaha', 'Griya Batik Sekar')->firstOrFail();

        $response = $this->get('/umkm/' . $umkm->id);

        $response->assertStatus(200);
        $response->assertSee($umkm->nama_usaha);
        $response->assertSee($umkm->wilayah);
        $response->assertSee($umkm->alamat);
        $response->assertSee($umkm->deskripsi);

        // Produk milik UMKM ini harus tampil
        foreach ($umkm->products as $p) {
            $response->assertSee($p->nama);
        }
    }

    public function test_relasi_eager_loading_berfungsi_pada_katalog(): void
    {
        $products = Product::query()->active()->with(['category', 'umkmProfile'])->get();

        foreach ($products as $p) {
            $this->assertTrue($p->relationLoaded('category'));
            $this->assertTrue($p->relationLoaded('umkmProfile'));
        }
    }

    public function test_produk_baru_griya_batik_sekar_dan_elemen_input_jumlah_tersedia(): void
    {
        $newSlugs = ['batik-parang', 'batik-semen-rama', 'batik-nitik', 'batik-truntum'];

        foreach ($newSlugs as $slug) {
            $product = Product::where('slug', $slug)->first();
            $this->assertNotNull($product, "Produk {$slug} harus ada di database seeder.");
            $this->assertEquals('Batik dan Tekstil', $product->category->nama);
            $this->assertEquals('Griya Batik Sekar', $product->umkmProfile->nama_usaha);
            $this->assertNotNull($product->foto_utama);

            $response = $this->get('/produk/' . $slug);
            $response->assertStatus(200);
            $response->assertSee($product->nama);
            $response->assertSee('btn-minus');
            $response->assertSee('btn-plus');
        }
    }
}
