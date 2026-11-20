<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\UserAddress;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Tests\TestCase;

class TahapEnamUasTest extends TestCase
{
    protected User $pembeli;
    protected User $penjual;
    protected Product $produk;
    protected Category $kategori;

    protected function setUp(): void
    {
        parent::setUp();

        $this->pembeli = User::where('email', 'pembeli@pesonajogja.test')->firstOrFail();
        $this->penjual = User::where('email', 'penjual@pesonajogja.test')->firstOrFail();
        $this->produk = Product::where('slug', 'kain-batik-tulis-kawung')->firstOrFail();
        $this->kategori = Category::where('slug', 'batik-dan-tekstil')->firstOrFail();
    }

    protected function tearDown(): void
    {
        Order::where('kode', 'like', 'PJ-TEST-%')
            ->orWhere('kode', 'like', 'PJ-EXPIRED-%')
            ->orWhere('kode', 'like', 'PJ-BATAL%')
            ->orWhere('kode', 'like', 'PJ-KIRIM-%')
            ->orWhere('kode', 'like', 'PJ-RESI-%')
            ->get()
            ->each(function ($o) {
                $o->items()->delete();
                $o->delete();
            });

        parent::tearDown();
    }

    /**
     * 1. Pengujian Manajemen Buku Alamat Pembeli
     */
    public function test_pembeli_dapat_mengelola_buku_alamat_pengiriman(): void
    {
        // 1. Tambah alamat baru
        $responseStore = $this->actingAs($this->pembeli)->post('/alamat', [
            'label' => 'Alamat Pengujian',
            'nama_penerima' => 'Budi Santoso Uji',
            'telepon' => '081299998888',
            'provinsi' => 'Jawa Barat',
            'kota' => 'Kota Bandung',
            'kecamatan' => 'Coblong',
            'kode_pos' => '40132',
            'alamat_jalan' => 'Jl. Dago Asri No. 15',
            'patokan' => 'Pagar Hitam',
            'is_utama' => 0,
        ]);

        $responseStore->assertRedirect();
        $this->assertDatabaseHas('user_addresses', [
            'user_id' => $this->pembeli->id,
            'label' => 'Alamat Pengujian',
            'provinsi' => 'Jawa Barat',
            'kota' => 'Kota Bandung',
        ]);

        $alamatBaru = UserAddress::where('user_id', $this->pembeli->id)
            ->where('label', 'Alamat Pengujian')
            ->firstOrFail();

        // 2. Jadikan sebagai alamat utama
        $responseUtama = $this->actingAs($this->pembeli)->patch("/alamat/{$alamatBaru->id}/utama");
        $responseUtama->assertRedirect();
        $this->assertTrue($alamatBaru->fresh()->is_utama);

        // 3. Validasi field alamat wajib
        $responseInvalid = $this->actingAs($this->pembeli)->post('/alamat', []);
        $responseInvalid->assertSessionHasErrors(['label', 'nama_penerima', 'telepon', 'provinsi', 'kota', 'kecamatan', 'kode_pos', 'alamat_jalan']);

        // 4. Hapus alamat
        $responseDelete = $this->actingAs($this->pembeli)->delete("/alamat/{$alamatBaru->id}");
        $responseDelete->assertRedirect();
        $this->assertDatabaseMissing('user_addresses', ['id' => $alamatBaru->id]);
    }

    /**
     * 2. Pengujian Auto-Deteksi Zona & Subsidi Ongkir Berdasarkan Provinsi Alamat
     */
    public function test_auto_deteksi_zona_dan_subsidi_ongkir_berdasarkan_provinsi(): void
    {
        // Buat alamat di Sumatera Utara (Zona: Sumatera, Kalimantan, Sulawesi)
        $alamatSumatera = UserAddress::create([
            'user_id' => $this->pembeli->id,
            'label' => 'Rumah Medan',
            'nama_penerima' => 'Budi Santoso',
            'telepon' => '081234567890',
            'provinsi' => 'Sumatera Utara',
            'kota' => 'Kota Medan',
            'kecamatan' => 'Medan Kota',
            'kode_pos' => '20212',
            'alamat_jalan' => 'Jl. Asia No. 88',
            'is_utama' => true,
        ]);

        // Kosongkan keranjang sebelumnya
        CartItem::where('user_id', $this->pembeli->id)->delete();

        // Isi keranjang
        CartItem::create([
            'user_id' => $this->pembeli->id,
            'product_id' => $this->produk->id,
            'qty' => 1,
        ]);

        // Checkout dengan address_id Sumatera
        $responseCheckout = $this->actingAs($this->pembeli)->post('/checkout', [
            'address_id' => $alamatSumatera->id,
        ]);

        $responseCheckout->assertRedirect();

        // Cek order yang terbentuk
        $order = Order::where('user_id', $this->pembeli->id)->latest('id')->firstOrFail();
        $this->assertEquals('Sumatera, Kalimantan, Sulawesi', $order->zona_kirim);
        $this->assertEquals('Sumatera Utara', $order->provinsi_tujuan);
        $this->assertEquals(40000, $order->ongkir);
        $this->assertEquals(20000, $order->subsidi_ongkir); // 50% dari 40.000
        $this->assertEquals($this->produk->harga + 40000 - 20000, $order->total);

        // Bersihkan
        $order->items()->delete();
        $order->delete();
        $alamatSumatera->delete();
    }

    /**
     * 3. Pengujian Pembuatan Order Mengisi Batas Bayar 24 Jam dan Token Pembayaran Unik
     */
    public function test_pembuatan_order_mengisi_batas_bayar_24_jam_dan_payment_token(): void
    {
        CartItem::where('user_id', $this->pembeli->id)->delete();

        CartItem::create([
            'user_id' => $this->pembeli->id,
            'product_id' => $this->produk->id,
            'qty' => 1,
        ]);

        $this->actingAs($this->pembeli)->post('/checkout', [
            'nama_penerima' => 'Budi Santoso',
            'telepon' => '081234567890',
            'alamat' => 'Jl. Malioboro No. 1, Yogyakarta',
            'provinsi' => 'DI Yogyakarta',
        ]);

        $order = Order::where('user_id', $this->pembeli->id)->latest('id')->firstOrFail();

        $this->assertNotNull($order->payment_token);
        $this->assertEquals(32, strlen($order->payment_token));
        $this->assertNotNull($order->batas_bayar_pada);
        $this->assertTrue($order->batas_bayar_pada->greaterThan(now()));

        // Bersihkan
        $order->items()->delete();
        $order->delete();
    }

    /**
     * 4. Pengujian Alur QRIS Lintas Perangkat (Akses HP & Polling Laptop)
     */
    public function test_alur_pembayaran_qris_lintas_perangkat_dan_polling_status(): void
    {
        $order = Order::create([
            'kode' => 'PJ-TEST-' . Str::upper(Str::random(6)),
            'user_id' => $this->pembeli->id,
            'nama_penerima' => 'Budi Santoso',
            'telepon' => '081234567890',
            'alamat' => 'Jl. Contoh Alamat No. 1',
            'zona_kirim' => 'Pulau Jawa',
            'subtotal' => 100000,
            'ongkir' => 20000,
            'subsidi_ongkir' => 10000,
            'total' => 110000,
            'status' => 'menunggu_bayar',
            'payment_token' => Str::random(32),
            'batas_bayar_pada' => now()->addDay(),
        ]);

        // 1. Layar HP: Akses GET /bayar-qris/{kode}/{token} (Publik tanpa login)
        $responseHpGet = $this->get(route('qris.bayar', ['kode' => $order->kode, 'token' => $order->payment_token]));
        $responseHpGet->assertStatus(200);
        $responseHpGet->assertSee($order->kode);
        $responseHpGet->assertSee('Konfirmasi Bayar Sekarang');

        // 2. Akses token salah harus 404
        $responseTokenSalah = $this->get(route('qris.bayar', ['kode' => $order->kode, 'token' => 'tokensalah123']));
        $responseTokenSalah->assertStatus(404);

        // 3. Polling Laptop sebelum bayar: status menunggu_bayar
        $responsePoll1 = $this->get(route('pesanan.status', $order->kode));
        $responsePoll1->assertStatus(200);
        $responsePoll1->assertJson(['status' => 'menunggu_bayar', 'is_paid' => false]);

        // 4. Layar HP: Submit Konfirmasi Bayar Sekarang (POST)
        $responseHpPost = $this->post(route('qris.bayar.post', ['kode' => $order->kode, 'token' => $order->payment_token]));
        $responseHpPost->assertStatus(200);
        $responseHpPost->assertSee('Pembayaran Berhasil');

        // Order di database berubah menjadi dikemas
        $this->assertEquals('dikemas', $order->fresh()->status);
        $this->assertNotNull($order->fresh()->dibayar_pada);

        // 5. Polling Laptop setelah HP konfirmasi: status otomatis lunas (is_paid true, status dikemas)
        $responsePoll2 = $this->get(route('pesanan.status', $order->kode));
        $responsePoll2->assertStatus(200);
        $responsePoll2->assertJson(['status' => 'dikemas', 'is_paid' => true]);

        // Bersihkan
        $order->items()->delete();
        $order->delete();
    }

    /**
     * 5. Pengujian Auto-Cancel Kedaluwarsa 24 Jam dan Restock Produk
     */
    public function test_auto_cancel_pesanan_kedaluwarsa_dan_pengembalian_stok(): void
    {
        $stokAwal = $this->produk->stok;

        // Buat pesanan contoh dengan kuantitas 2
        $order = Order::create([
            'kode' => 'PJ-EXPIRED-' . Str::upper(Str::random(4)),
            'user_id' => $this->pembeli->id,
            'nama_penerima' => 'Budi Santoso',
            'telepon' => '081234567890',
            'alamat' => 'Alamat Uji',
            'zona_kirim' => 'Pulau Jawa',
            'subtotal' => $this->produk->harga * 2,
            'ongkir' => 20000,
            'subsidi_ongkir' => 10000,
            'total' => ($this->produk->harga * 2) + 10000,
            'status' => 'menunggu_bayar',
            'payment_token' => Str::random(32),
            // Waktu batas bayar sengaja disetel ke masa lalu (kedaluwarsa)
            'batas_bayar_pada' => now()->subHour(),
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $this->produk->id,
            'umkm_profile_id' => $this->produk->umkm_profile_id,
            'nama_produk' => $this->produk->nama,
            'harga' => $this->produk->harga,
            'qty' => 2,
        ]);

        // Simulasikan pengurangan stok saat order dibuat
        $this->produk->decrement('stok', 2);
        $this->assertEquals($stokAwal - 2, $this->produk->fresh()->stok);

        // Jalankan artisan command pembatalan otomatis
        $this->artisan('pesanan:batalkan-kedaluwarsa')->assertSuccessful();

        // Verifikasi status order berubah menjadi dibatalkan
        $orderFresh = $order->fresh();
        $this->assertEquals('dibatalkan', $orderFresh->status);
        $this->assertStringContainsString('1x24 jam', $orderFresh->alasan_batal);
        $this->assertNotNull($orderFresh->dibatalkan_pada);

        // Verifikasi stok produk dikembalikan penuh
        $this->assertEquals($stokAwal, $this->produk->fresh()->stok);

        // Bersihkan
        $order->items()->delete();
        $order->delete();
    }

    /**
     * 6. Pengujian Pembatalan Manual oleh Pembeli dan Penjual Beserta Restock
     */
    public function test_pembatalan_manual_oleh_pembeli_dan_penjual_mengembalikan_stok(): void
    {
        $stokAwal = $this->produk->stok;

        // 1. Pembatalan oleh pembeli (status menunggu_bayar)
        $order1 = Order::create([
            'kode' => 'PJ-BATAL1-' . Str::upper(Str::random(4)),
            'user_id' => $this->pembeli->id,
            'nama_penerima' => 'Budi Santoso',
            'telepon' => '081234567890',
            'alamat' => 'Alamat Uji',
            'zona_kirim' => 'Pulau Jawa',
            'subtotal' => 100000,
            'ongkir' => 20000,
            'subsidi_ongkir' => 10000,
            'total' => 110000,
            'status' => 'menunggu_bayar',
        ]);
        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => $this->produk->id,
            'umkm_profile_id' => $this->produk->umkm_profile_id,
            'nama_produk' => $this->produk->nama,
            'harga' => 100000,
            'qty' => 1,
        ]);
        $this->produk->decrement('stok', 1);

        $responseBatalPembeli = $this->actingAs($this->pembeli)->post("/pesanan/{$order1->kode}/batal", [
            'alasan' => 'Ingin mengubah alamat pengiriman',
        ]);
        $responseBatalPembeli->assertRedirect();
        $this->assertEquals('dibatalkan', $order1->fresh()->status);
        $this->assertEquals($stokAwal, $this->produk->fresh()->stok);

        // 2. Pembatalan oleh penjual (status dikemas)
        $order2 = Order::create([
            'kode' => 'PJ-BATAL2-' . Str::upper(Str::random(4)),
            'user_id' => $this->pembeli->id,
            'nama_penerima' => 'Budi Santoso',
            'telepon' => '081234567890',
            'alamat' => 'Alamat Uji',
            'zona_kirim' => 'Pulau Jawa',
            'subtotal' => 100000,
            'ongkir' => 20000,
            'subsidi_ongkir' => 10000,
            'total' => 110000,
            'status' => 'dikemas',
            'dibayar_pada' => now(),
        ]);
        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => $this->produk->id,
            'umkm_profile_id' => $this->produk->umkm_profile_id,
            'nama_produk' => $this->produk->nama,
            'harga' => 100000,
            'qty' => 1,
        ]);
        $this->produk->decrement('stok', 1);

        $responseBatalPenjual = $this->actingAs($this->penjual)->post("/penjual/pesanan/{$order2->id}/batal", [
            'alasan' => 'Stok produk fisik rusak / tidak layak kirim',
        ]);
        $responseBatalPenjual->assertRedirect();
        $this->assertEquals('dibatalkan', $order2->fresh()->status);
        $this->assertEquals($stokAwal, $this->produk->fresh()->stok);

        // 3. Pembatalan saat sudah dikirim harus ditolak
        $order3 = Order::create([
            'kode' => 'PJ-KIRIM-' . Str::upper(Str::random(4)),
            'user_id' => $this->pembeli->id,
            'nama_penerima' => 'Budi Santoso',
            'telepon' => '081234567890',
            'alamat' => 'Alamat Uji',
            'zona_kirim' => 'Pulau Jawa',
            'subtotal' => 100000,
            'ongkir' => 20000,
            'subsidi_ongkir' => 10000,
            'total' => 110000,
            'status' => 'dikirim',
            'kurir' => 'JNE',
            'no_resi' => 'JNE123456789',
        ]);
        OrderItem::create([
            'order_id' => $order3->id,
            'product_id' => $this->produk->id,
            'umkm_profile_id' => $this->penjual->umkmProfile->id,
            'nama_produk' => $this->produk->nama,
            'harga' => 100000,
            'qty' => 1,
        ]);

        $this->actingAs($this->pembeli)->post("/pesanan/{$order3->kode}/batal", ['alasan' => 'Batal'])->assertSessionHas('error');
        $this->actingAs($this->penjual)->post("/penjual/pesanan/{$order3->id}/batal", ['alasan' => 'Batal'])->assertSessionHas('error');

        // Bersihkan
        $order1->items()->delete();
        $order1->delete();
        $order2->items()->delete();
        $order2->delete();
        $order3->items()->delete();
        $order3->delete();
    }

    /**
     * 7. Pengujian Penjual Wajib Input Kurir & Resi, serta Pembeli Konfirmasi Diterima
     */
    public function test_penjual_wajib_input_resi_dan_pembeli_konfirmasi_diterima(): void
    {
        $order = Order::create([
            'kode' => 'PJ-RESI-' . Str::upper(Str::random(4)),
            'user_id' => $this->pembeli->id,
            'nama_penerima' => 'Budi Santoso',
            'telepon' => '081234567890',
            'alamat' => 'Alamat Uji',
            'zona_kirim' => 'Pulau Jawa',
            'subtotal' => 100000,
            'ongkir' => 20000,
            'subsidi_ongkir' => 10000,
            'total' => 110000,
            'status' => 'dikemas',
            'dibayar_pada' => now(),
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $this->produk->id,
            'umkm_profile_id' => $this->penjual->umkmProfile->id,
            'nama_produk' => $this->produk->nama,
            'harga' => 100000,
            'qty' => 1,
        ]);

        // 1. Penjual coba ubah status ke dikirim tanpa resi (harus ditolak)
        $responseNoResi = $this->actingAs($this->penjual)->patch("/penjual/pesanan/{$order->id}/status", [
            'status' => 'dikirim',
        ]);
        $responseNoResi->assertSessionHasErrors(['kurir', 'no_resi']);

        // 2. Penjual input kurir & resi yang valid
        $responseValidResi = $this->actingAs($this->penjual)->patch("/penjual/pesanan/{$order->id}/status", [
            'status' => 'dikirim',
            'kurir' => 'J&T Express',
            'no_resi' => 'JT9988776655',
        ]);
        $responseValidResi->assertRedirect();

        $orderFresh = $order->fresh();
        $this->assertEquals('dikirim', $orderFresh->status);
        $this->assertEquals('J&T Express', $orderFresh->kurir);
        $this->assertEquals('JT9988776655', $orderFresh->no_resi);

        // 3. Pembeli melihat kurir & nomor resi di halaman detail pesanan
        $responseDetail = $this->actingAs($this->pembeli)->get("/pesanan/{$order->kode}");
        $responseDetail->assertStatus(200);
        $responseDetail->assertSee('J&T Express');
        $responseDetail->assertSee('JT9988776655');
        $responseDetail->assertSee('Pesanan Diterima');

        // 4. Pembeli menekan tombol Pesanan Diterima
        $responseTerima = $this->actingAs($this->pembeli)->post("/pesanan/{$order->kode}/terima");
        $responseTerima->assertRedirect();

        $this->assertEquals('selesai', $order->fresh()->status);
        $this->assertNotNull($order->fresh()->selesai_pada);

        // Bersihkan
        $order->items()->delete();
        $order->delete();
    }
}
