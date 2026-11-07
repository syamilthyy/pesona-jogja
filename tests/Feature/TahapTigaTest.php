<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class TahapTigaTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Bersihkan data pesanan dan keranjang sementara untuk pengujian
        OrderItem::query()->delete();
        Order::query()->delete();
        CartItem::query()->delete();
    }

    public function test_keranjang_tamu_dapat_menambah_produk_dan_menghitung_subtotal(): void
    {
        $product = Product::active()->where('stok', '>=', 5)->first();
        $this->assertNotNull($product);

        // Tamu menambahkan produk ke keranjang
        $response = $this->post('/keranjang', [
            'product_id' => $product->id,
            'qty' => 2,
        ]);

        $response->assertRedirect('/keranjang');
        $response->assertSessionHas('cart', [
            $product->id => 2,
        ]);

        // Buka halaman keranjang belanja
        $pageResponse = $this->get('/keranjang');
        $pageResponse->assertStatus(200);
        $pageResponse->assertSee($product->nama);
        $pageResponse->assertSee('Rp' . number_format($product->harga * 2, 0, ',', '.'));
    }

    public function test_keranjang_tamu_dapat_mengubah_qty_dan_menghapus_item(): void
    {
        $product = Product::active()->where('stok', '>=', 10)->first();
        $this->assertNotNull($product);

        // Set session keranjang
        $this->withSession([
            'cart' => [$product->id => 2],
        ]);

        // Halaman keranjang harus memuat tombol jumlah kustom dan tombol Ubah
        $pageResponse = $this->get('/keranjang');
        $pageResponse->assertStatus(200);
        $pageResponse->assertSee('data-action="decrease"', false);
        $pageResponse->assertSee('data-action="increase"', false);
        $pageResponse->assertSee('Ubah');

        // Ubah jumlah produk menjadi 3
        $updateResponse = $this->patch("/keranjang/{$product->id}", [
            'qty' => 3,
        ]);

        $updateResponse->assertRedirect('/keranjang');
        $this->assertEquals(3, session('cart')[$product->id]);

        // Hapus produk dari keranjang
        $deleteResponse = $this->delete("/keranjang/{$product->id}");
        $deleteResponse->assertRedirect('/keranjang');
        $this->assertArrayNotHasKey($product->id, session('cart', []));

        // Halaman keranjang kosong harus menampilkan empty state dengan ornamen gunungan
        $emptyResponse = $this->get('/keranjang');
        $emptyResponse->assertStatus(200);
        $emptyResponse->assertSee('Keranjang Belanja Masih Kosong');
        $emptyResponse->assertSee('Jelajahi Katalog Produk');
    }

    public function test_penggabungan_keranjang_tamu_ke_database_saat_login(): void
    {
        $pembeli = User::where('role', 'pembeli')->first();
        $this->assertNotNull($pembeli);

        $product = Product::active()->where('stok', '>=', 10)->first();
        $this->assertNotNull($product);

        // Simpan item awal di keranjang database pembeli
        CartItem::create([
            'user_id' => $pembeli->id,
            'product_id' => $product->id,
            'qty' => 1,
        ]);

        // Simulasikan keranjang tamu di session dengan produk yang sama
        $this->withSession([
            'cart' => [$product->id => 2],
        ]);

        // Pembeli login
        $response = $this->post('/masuk', [
            'email' => $pembeli->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/');

        // Item di database harus bertambah menjadi 1 + 2 = 3
        $dbItem = CartItem::where('user_id', $pembeli->id)
            ->where('product_id', $product->id)
            ->first();

        $this->assertNotNull($dbItem);
        $this->assertEquals(3, $dbItem->qty);

        // Session cart tamu harus dibersihkan
        $this->assertEmpty(session('cart', []));
    }

    public function test_penggabungan_keranjang_tamu_dibatasi_stok_maksimum_produk(): void
    {
        $pembeli = User::where('role', 'pembeli')->first();
        $this->assertNotNull($pembeli);

        $product = Product::active()->first();
        $this->assertNotNull($product);

        // Simulasikan keranjang tamu dengan kuantitas melebihi stok
        $excessiveQty = $product->stok + 10;
        $this->withSession([
            'cart' => [$product->id => $excessiveQty],
        ]);

        $this->post('/masuk', [
            'email' => $pembeli->email,
            'password' => 'password',
        ]);

        $dbItem = CartItem::where('user_id', $pembeli->id)
            ->where('product_id', $product->id)
            ->first();

        $this->assertNotNull($dbItem);
        $this->assertEquals($product->stok, $dbItem->qty);
    }

    public function test_tamu_belum_login_diarahkan_ke_login_saat_akses_checkout(): void
    {
        $response = $this->get('/checkout');

        $response->assertRedirect('/masuk');
        $response->assertSessionHas('info');
        $this->assertEquals(route('checkout'), session('url.intended'));
    }

    public function test_role_non_pembeli_dicegah_melakukan_checkout(): void
    {
        $penjual = User::where('role', 'penjual')->first();
        $this->assertNotNull($penjual);

        $response = $this->actingAs($penjual)->get('/checkout');

        $response->assertRedirect('/keranjang');
        $response->assertSessionHas('error', 'Gunakan akun pembeli untuk berbelanja.');

        $postResponse = $this->actingAs($penjual)->post('/checkout', [
            'nama_penerima' => 'Penjual Test',
            'telepon' => '08123456789',
            'alamat' => 'Yogyakarta',
            'zona_kirim' => 'Pulau Jawa',
        ]);

        $postResponse->assertRedirect('/keranjang');
        $postResponse->assertSessionHas('error', 'Gunakan akun pembeli untuk berbelanja.');
    }

    public function test_perhitungan_ongkir_dan_subsidi_resmi_sesuai_spesifikasi(): void
    {
        $pembeli = User::where('role', 'pembeli')->first();
        $this->assertNotNull($pembeli);

        // Cari produk dengan harga Rp450.000 (kain-batik-tulis-kawung) sesuai contoh di SPEC.md
        $product = Product::where('slug', 'kain-batik-tulis-kawung')->first();
        $this->assertNotNull($product);
        $this->assertEquals(450000, $product->harga);

        // Masukkan produk ke keranjang
        CartItem::create([
            'user_id' => $pembeli->id,
            'product_id' => $product->id,
            'qty' => 1,
        ]);

        $initialStock = $product->stok;

        // Kirim pesanan ke zona 'Pulau Jawa' (ongkir Rp20.000)
        $response = $this->actingAs($pembeli)->post('/checkout', [
            'nama_penerima' => 'Raden Wijaya',
            'telepon' => '081298765432',
            'alamat' => 'Jl. Malioboro No. 12, Sosromenduran, Gedong Tengen, Kota Yogyakarta',
            'zona_kirim' => 'Pulau Jawa',
        ]);

        // Verifikasi kalkulasi matematika:
        // Produk Rp450.000 + Ongkir Rp20.000 - Subsidi 50% (Rp10.000) = Rp460.000
        $order = Order::where('user_id', $pembeli->id)->latest('id')->first();
        $this->assertNotNull($order);

        $response->assertRedirect("/pesanan/{$order->kode}");

        $this->assertEquals(450000, $order->subtotal);
        $this->assertEquals(20000, $order->ongkir);
        $this->assertEquals(10000, $order->subsidi_ongkir);
        $this->assertEquals(460000, $order->total);
        $this->assertEquals('menunggu_bayar', $order->status);
        $this->assertNull($order->dibayar_pada);
        $this->assertMatchesRegularExpression('/^PJ-\d{8}-[A-Z0-9]{4}$/', $order->kode);

        // Verifikasi snapshot order_items
        $this->assertCount(1, $order->items);
        $orderItem = $order->items->first();
        $this->assertEquals($product->nama, $orderItem->nama_produk);
        $this->assertEquals(450000, $orderItem->harga);
        $this->assertEquals(1, $orderItem->qty);

        // Verifikasi stok berkurang
        $product->refresh();
        $this->assertEquals($initialStock - 1, $product->stok);

        // Verifikasi keranjang belanja dikosongkan
        $this->assertDatabaseMissing('cart_items', [
            'user_id' => $pembeli->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_checkout_dibatalkan_dan_keranjang_disesuaikan_jika_stok_kurang(): void
    {
        $pembeli = User::where('role', 'pembeli')->first();
        $this->assertNotNull($pembeli);

        $product = Product::active()->where('stok', '>', 0)->first();
        $this->assertNotNull($product);

        $availableStock = $product->stok;

        // Isi keranjang dengan kuantitas melebihi stok
        $excessiveQty = $availableStock + 5;
        $cartItem = CartItem::create([
            'user_id' => $pembeli->id,
            'product_id' => $product->id,
            'qty' => $excessiveQty,
        ]);

        $ordersBefore = Order::count();

        // Lakukan checkout
        $response = $this->actingAs($pembeli)->post('/checkout', [
            'nama_penerima' => 'Budi Santoso',
            'telepon' => '081234567890',
            'alamat' => 'Sleman, DIY',
            'zona_kirim' => 'Pulau Jawa',
        ]);

        $response->assertRedirect('/keranjang');
        $response->assertSessionHas('error');

        // Tidak ada pesanan baru yang dibuat (transaksi rollback)
        $this->assertEquals($ordersBefore, Order::count());

        // Keranjang disesuaikan ke stok yang tersedia
        $cartItem->refresh();
        $this->assertEquals($availableStock, $cartItem->qty);
    }

    public function test_akses_pesanan_milik_orang_lain_ditolak(): void
    {
        $pembeliA = User::where('role', 'pembeli')->first();
        $this->assertNotNull($pembeliA);

        // Buat pembeli kedua
        $pembeliB = User::firstOrCreate(
            ['email' => 'pembeli2@pesonajogja.test'],
            [
                'name' => 'Pembeli Kedua',
                'password' => bcrypt('password'),
                'role' => 'pembeli',
            ]
        );

        // Buat pesanan milik pembeli A
        $orderA = Order::create([
            'kode' => 'PJ-20261107-TEST',
            'user_id' => $pembeliA->id,
            'nama_penerima' => 'Pembeli A',
            'telepon' => '08111111111',
            'alamat' => 'Bantul',
            'zona_kirim' => 'Pulau Jawa',
            'subtotal' => 100000,
            'ongkir' => 20000,
            'subsidi_ongkir' => 10000,
            'total' => 110000,
            'status' => 'menunggu_bayar',
        ]);

        // Pembeli B mencoba membuka detail pesanan pembeli A
        $responseDetail = $this->actingAs($pembeliB)->get("/pesanan/{$orderA->kode}");
        $responseDetail->assertStatus(403);

        // Pembeli B mencoba membayar pesanan pembeli A
        $responseBayar = $this->actingAs($pembeliB)->post("/pesanan/{$orderA->kode}/bayar");
        $responseBayar->assertStatus(403);
    }

    public function test_bayar_simulasi_mengubah_status_ke_dikemas_dan_mengisi_dibayar_pada(): void
    {
        $pembeli = User::where('role', 'pembeli')->first();
        $this->assertNotNull($pembeli);

        $order = Order::create([
            'kode' => 'PJ-20261107-SIMU',
            'user_id' => $pembeli->id,
            'nama_penerima' => 'Pembeli Demo',
            'telepon' => '08222222222',
            'alamat' => 'Kota Yogyakarta',
            'zona_kirim' => 'Pulau Jawa',
            'subtotal' => 200000,
            'ongkir' => 20000,
            'subsidi_ongkir' => 10000,
            'total' => 210000,
            'status' => 'menunggu_bayar',
        ]);

        // Pemilik pesanan melakukan simulasi pembayaran
        $response = $this->actingAs($pembeli)->post("/pesanan/{$order->kode}/bayar");

        $response->assertRedirect("/pesanan/{$order->kode}");
        $response->assertSessionHas('success');

        $order->refresh();
        $this->assertEquals('dikemas', $order->status);
        $this->assertNotNull($order->dibayar_pada);
    }

    public function test_header_menampilkan_jumlah_item_keranjang(): void
    {
        $product = Product::active()->where('stok', '>=', 5)->first();
        $this->assertNotNull($product);

        // Keranjang tamu dengan 2 item
        $responseGuest = $this->withSession([
            'cart' => [$product->id => 2],
        ])->get('/');

        $responseGuest->assertStatus(200);
        $responseGuest->assertSee('2'); // Badge keranjang menampilkan 2
    }
}
