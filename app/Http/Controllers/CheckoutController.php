<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\UserAddress;
use App\Services\WilayahService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InsufficientStockException extends \RuntimeException
{
    public function __construct(
        public int $cartItemId,
        public int $availableStock,
        string $message
    ) {
        parent::__construct($message);
    }
}

class CheckoutController extends Controller
{
    /**
     * Tampilkan formulir checkout (/checkout)
     */
    public function index()
    {
        // 1. Pemeriksaan tamu (belum login)
        if (!Auth::check()) {
            session()->put('url.intended', route('checkout'));
            return redirect()->route('login')
                ->with('info', 'Silakan masuk atau daftar terlebih dahulu untuk melanjutkan ke pembayaran.');
        }

        $user = Auth::user();

        // 2. Pemeriksaan peran: hanya pembeli yang boleh checkout
        if (!$user->isPembeli()) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Gunakan akun pembeli untuk berbelanja.');
        }

        // 3. Ambil item keranjang pembeli
        $cartItems = CartItem::query()
            ->with(['product.umkmProfile', 'product.category'])
            ->where('user_id', $user->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Keranjang belanja Anda masih kosong. Silakan pilih produk terlebih dahulu.');
        }

        // 4. Periksa ketersediaan stok & status aktif produk
        $hasAdjustment = false;
        foreach ($cartItems as $item) {
            $product = $item->product;

            if (!$product || !$product->is_active) {
                $item->delete();
                $hasAdjustment = true;
                continue;
            }

            if ($product->stok < $item->qty) {
                if ($product->stok > 0) {
                    $item->update(['qty' => $product->stok]);
                } else {
                    $item->delete();
                }
                $hasAdjustment = true;
            }
        }

        if ($hasAdjustment) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Terdapat penyesuaian ketersediaan stok atau status produk pada keranjang Anda. Silakan periksa kembali sebelum melanjutkan pembayaran.');
        }

        // Hitung subtotal
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $subtotal += $item->product->harga * $item->qty;
        }

        // Ambil buku alamat tersimpan pembeli
        $addresses = $user->addresses;
        $activeAddress = $user->alamatUtama ?? $addresses->first();
        $provinsiList = WilayahService::getProvinsiList();

        $zonaList = config('daerah.zona', []);
        $subsidiPersen = (int) config('daerah.subsidi_persen', 50);

        if ($activeAddress) {
            $ongkirInfo = WilayahService::hitungBiayaKirim($activeAddress->provinsi);
            $defaultZona = $ongkirInfo['zona'];
            $defaultOngkir = $ongkirInfo['ongkir'];
            $defaultSubsidi = $ongkirInfo['subsidi'];
            $defaultTotal = (int) ($subtotal + $defaultOngkir - $defaultSubsidi);
        } else {
            $defaultZona = array_key_first($zonaList) ?? 'Pulau Jawa';
            $defaultOngkir = (int) ($zonaList[$defaultZona] ?? 20000);
            $defaultSubsidi = (int) floor(($defaultOngkir * $subsidiPersen) / 100);
            $defaultTotal = (int) ($subtotal + $defaultOngkir - $defaultSubsidi);
        }

        return view('checkout.index', compact(
            'user',
            'cartItems',
            'subtotal',
            'addresses',
            'activeAddress',
            'provinsiList',
            'zonaList',
            'subsidiPersen',
            'defaultZona',
            'defaultOngkir',
            'defaultSubsidi',
            'defaultTotal'
        ));
    }

    /**
     * Proses pembuatan pesanan baru dalam satu transaksi database
     */
    public function store(Request $request)
    {
        // 1. Pemeriksaan tamu
        if (!Auth::check()) {
            session()->put('url.intended', route('checkout'));
            return redirect()->route('login')
                ->with('info', 'Silakan masuk atau daftar terlebih dahulu untuk melanjutkan ke pembayaran.');
        }

        $user = Auth::user();

        // 2. Pemeriksaan role pembeli
        if (!$user->isPembeli()) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Gunakan akun pembeli untuk berbelanja.');
        }

        $zonaList = config('daerah.zona', []);

        // 3. Resolusi alamat: Apakah menggunakan address_id tersimpan atau input langsung?
        if ($request->filled('address_id')) {
            $address = $user->addresses()->findOrFail($request->address_id);
            $namaPenerima = $address->nama_penerima;
            $telepon = $address->telepon;
            $alamatLengkap = $address->alamat_lengkap;
            $provinsiTujuan = $address->provinsi;
            $zonaKirim = WilayahService::getZonaByProvinsi($address->provinsi);
        } else {
            // Validasi formulir pengiriman (kompatibilitas dengan tes lama & form manual)
            $rules = [
                'nama_penerima' => ['required', 'string', 'max:255'],
                'telepon' => ['required', 'string', 'max:20'],
                'alamat' => ['required', 'string', 'max:1000'],
            ];

            if ($request->filled('zona_kirim')) {
                $rules['zona_kirim'] = ['required', 'string'];
            }

            $validated = $request->validate($rules, [
                'nama_penerima.required' => 'Nama penerima pesanan wajib diisi.',
                'telepon.required' => 'Nomor telepon penerima wajib diisi.',
                'alamat.required' => 'Alamat lengkap pengiriman wajib diisi.',
            ]);

            $namaPenerima = $validated['nama_penerima'];
            $telepon = $validated['telepon'];
            $alamatLengkap = $validated['alamat'];

            if ($request->filled('provinsi')) {
                $provinsiTujuan = $request->provinsi;
                $zonaKirim = WilayahService::getZonaByProvinsi($request->provinsi);
            } elseif ($request->filled('zona_kirim') && isset($zonaList[$request->zona_kirim])) {
                $zonaKirim = $request->zona_kirim;
                $provinsiTujuan = null;
            } else {
                $zonaKirim = 'Pulau Jawa';
                $provinsiTujuan = 'DI Yogyakarta';
            }
        }

        try {
            $order = DB::transaction(function () use ($user, $namaPenerima, $telepon, $alamatLengkap, $zonaKirim, $provinsiTujuan, $zonaList) {
                // Ambil item keranjang dengan lock
                $cartItems = CartItem::where('user_id', $user->id)->get();

                if ($cartItems->isEmpty()) {
                    throw new \RuntimeException('Keranjang belanja Anda kosong.');
                }

                $subtotal = 0;
                $productsToUpdate = [];

                // Validasi setiap produk dengan lockForUpdate() untuk mencegah race conditions stok
                foreach ($cartItems as $item) {
                    $product = Product::where('id', $item->product_id)->lockForUpdate()->first();

                    if (!$product || !$product->is_active) {
                        $nama = $product->nama ?? 'Produk';
                        throw new InsufficientStockException(
                            $item->id,
                            0,
                            "Produk '{$nama}' sudah tidak aktif dan telah dihapus dari keranjang Anda."
                        );
                    }

                    if ($product->stok < $item->qty) {
                        throw new InsufficientStockException(
                            $item->id,
                            $product->stok,
                            "Stok produk '{$product->nama}' tidak mencukupi (tersedia {$product->stok}). Keranjang Anda telah disesuaikan."
                        );
                    }

                    $subtotal += (int) $product->harga * (int) $item->qty;
                    $productsToUpdate[] = [
                        'product' => $product,
                        'qty' => (int) $item->qty,
                        'harga' => (int) $product->harga,
                        'nama' => $product->nama,
                        'umkm_profile_id' => $product->umkm_profile_id,
                    ];
                }

                // Hitung ulang ongkos kirim dan subsidi secara ketat di server
                $ongkir = (int) ($zonaList[$zonaKirim] ?? 20000);
                $subsidiPersen = (int) config('daerah.subsidi_persen', 50);
                $subsidi = (int) floor(($ongkir * $subsidiPersen) / 100);
                $total = (int) ($subtotal + $ongkir - $subsidi);

                // Pembuatan kode pesanan unik PJ-YYYYMMDD-XXXX
                $today = now()->format('Ymd');
                do {
                    $random = strtoupper(Str::random(4));
                    $kode = "PJ-{$today}-{$random}";
                } while (Order::where('kode', $kode)->exists());

                // Simpan data order dengan payment_token & batas_bayar_pada (+24 jam)
                $order = Order::create([
                    'kode' => $kode,
                    'user_id' => $user->id,
                    'nama_penerima' => $namaPenerima,
                    'telepon' => $telepon,
                    'alamat' => $alamatLengkap,
                    'zona_kirim' => $zonaKirim,
                    'provinsi_tujuan' => $provinsiTujuan,
                    'subtotal' => $subtotal,
                    'ongkir' => $ongkir,
                    'subsidi_ongkir' => $subsidi,
                    'total' => $total,
                    'status' => 'menunggu_bayar',
                    'payment_token' => Str::random(32),
                    'batas_bayar_pada' => now()->addDay(),
                    'dibayar_pada' => null,
                ]);

                // Simpan snapshot setiap produk di order_items & kurangi stok
                foreach ($productsToUpdate as $entry) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $entry['product']->id,
                        'umkm_profile_id' => $entry['umkm_profile_id'],
                        'nama_produk' => $entry['nama'],
                        'harga' => $entry['harga'],
                        'qty' => $entry['qty'],
                    ]);

                    $entry['product']->decrement('stok', $entry['qty']);
                }

                // Kosongkan keranjang belanja pengguna setelah order berhasil dibuat
                CartItem::where('user_id', $user->id)->delete();

                return $order;
            });

            return redirect()->route('pesanan.show', $order->kode)
                ->with('success', 'Pesanan Anda berhasil dibuat! Silakan lanjutkan ke pembayaran QRIS simulasi.');

        } catch (InsufficientStockException $e) {
            // Perbarui keranjang di luar transaksi yang di-rollback
            if ($e->availableStock > 0) {
                CartItem::where('id', $e->cartItemId)->update(['qty' => $e->availableStock]);
            } else {
                CartItem::where('id', $e->cartItemId)->delete();
            }

            return redirect()->route('keranjang.index')
                ->with('error', $e->getMessage());
        } catch (\RuntimeException $e) {
            return redirect()->route('keranjang.index')
                ->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Terjadi kendala saat memproses pesanan Anda. Silakan coba kembali.');
        }
    }
}
