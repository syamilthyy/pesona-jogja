# SPEC_UAS: Pesona Jogja — Penyempurnaan Aplikasi Penuh (Fase UAS)

Dokumen ini adalah kelanjutan resmi dari `SPEC.md` (setelah Tahap 1 s/d Tahap 5 selesai dan lulus 51 feature tests). Baca seluruhnya bersama `AGENTS.md` dan `SPEC.md` sebelum menulis kode. Jika ada hal yang tidak tertulis di sini, **tanyakan ke Mil, jangan berasumsi**.

## 0. Konteks Pembaruan UAS
- Proyek dilanjutkan menjadi **aplikasi web utuh untuk penilaian UAS mata kuliah Kewirausahaan / Technopreneurship**.
- **Aturan Emas:** Seluruh fitur yang sudah berjalan dan lulus di `TahapSatuTest` hingga `TahapLimaTest` **tidak boleh rusak**. Fitur baru dibangun di atas skema database dan arsitektur yang sudah ada.
- Fokus pembaruan fase ini:
  1. Buku Alamat Terstruktur (Provinsi, Kota/Kabupaten, Kecamatan, Kode Pos, Detail Jalan) dengan **penentuan otomatis zona pengiriman & subsidi ongkir** berdasarkan provinsi alamat tujuan.
  2. Pembayaran simulasi **QRIS lintas perangkat** (scan QR dari laptop menggunakan kamera HP &rarr; halaman konfirmasi di HP &rarr; laptop otomatis mendeteksi status lunas secara real-time tanpa refresh).
  3. **Batas waktu pembayaran 1 hari (24 jam)** dengan hitung mundur dan pembatalan otomatis beserta pengembalian stok.
  4. Penutupan siklus transaksi (*closing the loop*): pembatalan manual + pengembalian stok, input kurir & nomor resi oleh penjual, serta konfirmasi pesanan diterima oleh pembeli.

## 1. Lingkungan & Aturan Teknis
- Stack: PHP 8.3, Laravel 12, MySQL 8.4 (`pesona_jogja`), Blade + Tailwind CSS (Vite).
- **Paket QR Code:** Diperbolehkan memasang paket ringan tanpa dependensi berat seperti `simplesoftwareio/simple-qrcode` (Composer) ATAU library JS client-side ringan (`qrcodejs` via npm/lokal) agar QRIS tampil offline tanpa internet. Pilih yang paling stabil dan bebas error di PHP 8.3.
- Seluruh antarmuka, label tombol, dan pesan validasi wajib **Bahasa Indonesia** yang sopan dan jelas.
- Desain tetap mengikuti aturan `SPEC.md` Bagian 6: halaman publik bernuansa gelap Jawa (`#0F0D0C`, aksen `emas` `#D4A84A`), sedangkan halaman dasbor (`penjual`, `admin`, `super_admin`) tetap **polos dan fungsional tanpa ornamen**.

## 2. Perubahan Skema Database (Migrasi Baru)
Buat migrasi baru (**jangan mengubah atau menghapus migrasi lama**):

### A. Tabel Baru `user_addresses`
Menyimpan daftar alamat tersimpan milik pengguna (pembeli):
- `id`
- `user_id` (foreign key ke `users`, `onDelete('cascade')`)
- `label` (`string`, default `'Rumah'` — misal: `Rumah`, `Kantor`)
- `nama_penerima` (`string`)
- `telepon` (`string`)
- `provinsi` (`string`)
- `kota` (`string`)
- `kecamatan` (`string`)
- `kode_pos` (`string`, 10 karakter)
- `alamat_jalan` (`text`) — nama jalan, gedung, nomor rumah, RT/RW
- `patokan` (`string`, nullable) — detail lainnya (blok/unit/patokan)
- `is_utama` (`boolean`, default `false`)
- `timestamps`

### B. Penambahan Kolom pada Tabel `orders`
- `provinsi_tujuan` (`string`, nullable) — snapshot provinsi tujuan pengiriman.
- `payment_token` (`string`, unique, nullable) — token acak untuk tautan konfirmasi QRIS dari HP tanpa perlu login ulang di browser HP.
- `batas_bayar_pada` (`timestamp`, nullable) — diisi `created_at + 24 jam` saat order dibuat.
- `kurir` (`string`, nullable) — nama ekspedisi pengiriman.
- `no_resi` (`string`, nullable) — nomor resi pengiriman.
- `alasan_batal` (`string`, nullable) — alasan pembatalan pesanan.
- `dibatalkan_pada` (`timestamp`, nullable) — waktu dibatalkan.
- `selesai_pada` (`timestamp`, nullable) — waktu pesanan selesai/diterima.

## 3. Spesifikasi Fitur Wajib UAS

### A. Buku Alamat Terstruktur & Auto-Deteksi Zona Ongkir
1. **Data Referensi Wilayah Indonesia (Offline/Seeder/Config):**
   - Sediakan data referensi wilayah Indonesia (seluruh 38 Provinsi beserta daftar Kota/Kabupaten utama dan contoh Kecamatan/Kode Pos) dalam file `config/wilayah.php` atau tabel/JSON lokal agar form pilihan bertingkat (`Provinsi` &rarr; `Kota/Kabupaten` &rarr; `Kecamatan` &rarr; `Kode Pos`) serta pencarian cepat berjalan cepat tanpa internet.
   - Setiap **Provinsi** harus memiliki pemetaan otomatis ke salah satu kunci zona di `config/daerah.php`:
     - Provinsi di Pulau Jawa (Banten, DKI Jakarta, Jawa Barat, Jawa Tengah, DI Yogyakarta, Jawa Timur) &rarr; `Pulau Jawa`.
     - Provinsi di Sumatera, Kalimantan, Sulawesi &rarr; `Sumatera, Kalimantan, Sulawesi`.
     - Provinsi di Bali, NTB, NTT, Maluku, Papua &rarr; `Indonesia timur` (sesuaikan atau lengkapi pemetaan di `config/daerah.php` agar 100% provinsi tercakup).
2. **Manajemen Alamat di `/checkout` (dan `/alamat`):**
   - Di halaman `/checkout`, tampilkan kartu **Alamat Pengiriman** yang aktif (mengambil `is_utama = true` atau alamat pertama user).
   - Sediakan tombol **"Ubah / Pilih Alamat Lain"** yang membuka modal/panel daftar alamat tersimpan serta tombol **"+ Tambah Alamat Baru"**.
   - Formulir **Alamat Baru** wajib memvalidasi: Nama Lengkap, Nomor Telepon, Provinsi, Kota/Kabupaten, Kecamatan, Kode Pos, Alamat Jalan Lengkap (nama jalan/gedung/no. rumah), Patokan (opsional), Label (`Rumah`/`Kantor`), dan checkbox `Atur sebagai Alamat Utama`.
   - Pembeli **wajib** memiliki/memilih alamat lengkap sebelum dapat membuat pesanan.
3. **Kalkulasi Otomatis Zona & Subsidi:**
   - Hilangkan dropdown manual zona kirim di `/checkout`.
   - Begitu alamat dipilih atau ditambahkan, tampilan checkout otomatis menampilkan **Zona Pengiriman terdeteksi**, **Ongkos Kirim**, **Potongan Subsidi Ongkir Pemda (50%)**, dan **Total Akhir**.
   - Saat order dibuat di server, sistem menghitung ulang `zona_kirim`, `ongkir`, `subsidi_ongkir`, dan `total` berdasarkan `provinsi` dari alamat yang dipilih.

### B. Pembayaran Simulasi QRIS Lintas Perangkat & Batas Waktu 24 Jam
1. **Batas Waktu Pembayaran 1 Hari (24 Jam):**
   - Saat order dibuat, set `batas_bayar_pada = now()->addDay()` dan generate `payment_token = Str::random(32)`.
   - Tampilkan **Countdown Timer (Jam : Menit : Detik)** batas waktu pembayaran di halaman `/pesanan/{kode}` selama status `menunggu_bayar`.
2. **Auto-Cancel & Pengembalian Stok saat Kedaluwarsa:**
   - Buat layanan/method `Order::batalkanJikaKedaluwarsa()` dan Artisan command `pesanan:batalkan-kedaluwarsa`.
   - Jika order berstatus `menunggu_bayar` dan `now()->greaterThan($order->batas_bayar_pada)`, sistem otomatis mengubah status menjadi `dibatalkan`, mengisi `alasan_batal = 'Melewati batas waktu pembayaran (1x24 jam)'`, mengisi `dibatalkan_pada`, dan **mengembalikan stok produk (`products.stok + qty`)** dalam transaksi database.
   - Pengecekan ini dijalankan otomatis saat halaman `/pesanan`, `/pesanan/{kode}`, atau endpoint status pembayaran diakses.
3. **Tampilan QRIS & Scan HP (`GET /bayar-qris/{kode}/{token}`):**
   - Di halaman `/pesanan/{kode}` (saat `menunggu_bayar`), tampilkan kartu **Pembayaran QRIS Simulasi** berlogo mitra `config('daerah.sponsor')` (Bank Pembangunan Daerah DIY) beserta **gambar/SVG QR Code** yang mengarah ke URL:
     `route('qris.bayar', ['kode' => $order->kode, 'token' => $order->payment_token])`
   - Tambahkan panduan singkat di bawah QR: *"Pindai kode QR menggunakan kamera HP Anda (pastikan HP dan perangkat ini terhubung ke jaringan Wi-Fi yang sama)"*, serta tampilkan juga tombol cadangan **"Buka Halaman Simulasi Bayar"** untuk memudahkan pengujian tanpa HP.
   - **Halaman Konfirmasi HP (`/bayar-qris/{kode}/{token}`):** Halaman publik ringan (mobile-first, tanpa harus login di HP) yang memvalidasi `kode` dan `token`. Menampilkan detail tagihan `Pesona Jogja`, nomor order, total bayar, dan tombol besar **"Konfirmasi Bayar Sekarang"** (`POST /bayar-qris/{kode}/{token}`).
   - Jika sudah lewat `batas_bayar_pada` atau status bukan `menunggu_bayar`, halaman HP menampilkan status bahwa tagihan sudah kedaluwarsa/tidak valid.
   - Ketika tombol **"Konfirmasi Bayar Sekarang"** di HP ditekan, status order di database berubah menjadi `dikemas` dan `dibayar_pada` diisi `now()`, lalu HP menampilkan layar sukses *"Pembayaran Berhasil Dikonfirmasi"*.
4. **Deteksi Otomatis di Laptop (Real-Time Polling):**
   - Halaman `/pesanan/{kode}` memiliki skrip JS ringan yang melakukan request `GET /pesanan/{kode}/status` setiap **2,5 detik** selama status masih `menunggu_bayar`.
   - Begitu response mengembalikan status `dikemas` (setelah user klik konfirmasi di HP) atau `dibatalkan` (jika waktu habis), halaman laptop otomatis memperbarui tampilan status menjadi lunas/dibatalkan dengan notifikasi visual tanpa user perlu menekan F5/refresh.

### C. Closing the Loop: Pembatalan Manual, Input Resi, & Konfirmasi Diterima
1. **Pembatalan Manual + Restock Otomatis:**
   - **Pembeli (`/pesanan/{kode}`):** Dapat menekan tombol **"Batalkan Pesanan"** dengan memilih alasan pembatalan **hanya jika** status masih `menunggu_bayar`.
   - **Penjual (`/penjual/pesanan/{id}`):** Dapat membatalkan pesanan yang memuat produknya **hanya jika** status `menunggu_bayar` atau `dikemas` (wajib mengisi alasan pembatalan).
   - Setiap pembatalan wajib menggunakan `DB::transaction` + `lockForUpdate` untuk mengubah status ke `dibatalkan` dan mengembalikan `stok` ke tabel `products`.
2. **Input Kurir & Nomor Resi oleh Penjual (`/penjual/pesanan/{id}`):**
   - Saat mengubah status dari `dikemas` ke `dikirim`, penjual **wajib** mengisi `kurir` (ekspedisi) dan `no_resi` (minimal 5 karakter).
   - Data `kurir` dan `no_resi` ditampilkan pada halaman detail pesanan pembeli (`/pesanan/{kode}`), penjual (`/penjual/pesanan/{id}`), dan admin (`/admin/pesanan/{id}`).
3. **Konfirmasi Pesanan Diterima oleh Pembeli (`/pesanan/{kode}`):**
   - Saat status pesanan `dikirim`, pembeli melihat tombol utama **"Pesanan Diterima"** untuk menyelesaikan pesanan (`status = 'selesai'`, `selesai_pada = now()`).

## 4. Pengujian Otomatis (`tests/Feature/TahapEnamUasTest.php`)
Tulis feature test komprehensif yang mencakup:
1. Manajemen alamat pembeli (`user_addresses`): tambah alamat baru, set alamat utama, validasi field alamat wajib lengkap.
2. Auto-deteksi zona & subsidi ongkir saat checkout berdasarkan provinsi alamat (contoh: alamat provinsi `DI Yogyakarta` atau `Jawa Barat` otomatis memilih zona Pulau Jawa Rp20.000 dengan subsidi Rp10.000; alamat provinsi `Sumatera Utara` otomatis zona Sumatera Rp40.000 dengan subsidi Rp20.000).
3. Pembuatan order otomatis mengisi `batas_bayar_pada` (+24 jam) dan `payment_token`.
4. Alur QRIS lintas perangkat: akses `GET /bayar-qris/{kode}/{token}` valid, submit `POST /bayar-qris/{kode}/{token}` mengubah status menjadi `dikemas` dan mengisi `dibayar_pada`, serta endpoint JSON `/pesanan/{kode}/status` mengembalikan status terbaru. Token salah ditolak (404/403).
5. Auto-cancel kedaluwarsa: jika `batas_bayar_pada` dimundurkan ke masa lalu (`Carbon::setTestNow`), akses ke pesanan atau command `pesanan:batalkan-kedaluwarsa` otomatis mengubah status ke `dibatalkan` dan mengembalikan stok produk.
6. Pembatalan manual pembeli (`menunggu_bayar`) dan penjual (`dikemas`) mengembalikan stok; pembatalan saat `dikirim` ditolak.
7. Penjual wajib mengisi `kurir` dan `no_resi` saat mengubah status ke `dikirim`; pembeli dapat menekan **"Pesanan Diterima"** hingga status menjadi `selesai`.
8. Jalankan `php artisan migrate:fresh --seed` dan pastikan seluruh test suite (`TahapSatuTest` s/d `TahapEnamUasTest`) lulus 100%, lalu lakukan `git commit`.