# SPEC: Pesona Jogja, Marketplace Oleh-oleh Daerah

Dokumen ini adalah satu-satunya sumber kebenaran untuk proyek. Baca seluruhnya sebelum menulis kode. Kalau ada hal yang tidak tertulis di sini, **tanyakan ke Mil, jangan berasumsi**.

## 0. Konteks

- Tugas kuliah Kewirausahaan (Technopreneurship), Universitas Pamulang, Kelompok 1. Ide bisnis: platform marketplace B2G2C yang bekerja sama dengan Pemda, menjual produk UMKM daerah yang sudah dikurasi dinas, dengan subsidi ongkir.
- Website ini adalah bukti implementasi (C6) yang dipresentasikan **langsung di kelas** lewat localhost. Prioritas: **tampilan sisi pembeli yang meyakinkan**, alur beli yang jalan dari awal sampai akhir, dan nuansa daerah yang kuat. Fitur lain boleh sederhana.
- Presentasi sekitar 2 minggu dari 30 Oktober 2026. Pengembang: Mil, sendirian.
- Daerah demo: **Daerah Istimewa Yogyakarta**. Nama platform: **Pesona Jogja**. Nama, daerah, dinas, sponsor, dan subsidi harus bisa diganti dari satu file konfigurasi (`config/daerah.php`) supaya konsep "platform per daerah" bisa dijelaskan.

## 1. Lingkungan dan aturan kerja

- Windows, Laragon. URL lokal: `http://pesona-jogja.test`. Folder: `C:\laragon\www\pesona-jogja`.
- PHP 8.3, Laravel 12, MySQL 8.4 (database `pesona_jogja`, user `root`, tanpa password), Node 22, Composer 2.
- Frontend: Blade + Tailwind CSS lewat Vite. Starter Laravel 12 setahu Mil sudah membawa Tailwind dan Vite; cek `package.json` dan `resources/css/app.css` lalu pakai yang sudah ada. Jalankan `npm install` dan `npm run dev`.
- **Autentikasi ditulis manual** (register, login, logout dengan `Auth` facade). Jangan pasang starter kit atau paket auth.
- **Dilarang** tanpa izin Mil: mengubah `.env`, menginstal paket Composer/npm di luar yang disebut di sini, menghapus migrasi yang sudah dijalankan, atau mengubah struktur di luar spesifikasi.
- Antarmuka seluruhnya **Bahasa Indonesia**, kalimat biasa (bukan HURUF BESAR semua), tombol memakai kata kerja yang jelas ("Tambah ke keranjang", bukan "Submit"). Pesan error menjelaskan masalah dan cara memperbaikinya.
- Kerjakan **per tahap** (bagian 8). Di akhir tiap tahap: jalankan `php artisan migrate:fresh --seed`, buka halaman yang berubah, pastikan tidak error, lalu `git commit` dengan pesan jelas. Jangan lanjut ke tahap berikutnya kalau tahap sekarang belum jalan.
- Setiap form memakai validasi server-side, proteksi CSRF, dan pesan validasi berbahasa Indonesia. Unggahan foto: hanya jpg/png/webp, maksimal 2 MB.

## 2. Role dan akses

Kolom `users.role`, nilai: `pembeli` (default saat register), `penjual`, `admin`, `super_admin`. Buat middleware `role:...`.

| Role | Bisa melakukan |
|---|---|
| pembeli | Jelajah katalog, keranjang, checkout, lihat riwayat pesanan sendiri |
| penjual | Kelola profil UMKM sendiri, CRUD produk **miliknya**, upload foto, lihat pesanan yang berisi produknya dan ubah statusnya |
| admin | Admin daerah/Dinas: lihat semua UMKM, produk, pesanan di daerahnya; aktif/nonaktifkan produk; kelola kategori |
| super_admin | Pengelola platform pusat: lihat ringkasan, kelola pengguna (ubah role), lihat daftar daerah mitra (data statis contoh) |

Pembagian admin vs super_admin di atas sudah dikonfirmasi Mil. Jangan membangun fitur tambahan di luar tabel ini.

## 3. Skema database

Gunakan migrasi Laravel, foreign key dengan `constrained()`, dan `onDelete` yang masuk akal.

- `users`: id, name, email (unique), password, role (default `pembeli`), phone (nullable), timestamps.
- `umkm_profiles`: id, user_id (unique, fk), nama_usaha, wilayah (kabupaten/kecamatan, string), alamat, deskripsi (text), logo_path (nullable), is_curated (boolean, default true), timestamps.
- `categories`: id, nama, slug (unique).
- `products`: id, umkm_profile_id (fk), category_id (fk), nama, slug (unique), deskripsi (text), cerita (text, storytelling budaya), harga (unsigned integer, rupiah), stok (unsigned integer), berat_gram (unsigned integer), foto_utama (string, nullable), is_active (boolean, default true), timestamps.
- `product_images`: id, product_id (fk), path, urutan (unsigned tinyint). Opsional, foto tambahan.
- `cart_items`: id, user_id (fk), product_id (fk), qty (unsigned), unique(user_id, product_id), timestamps. Keranjang tamu (belum login) disimpan di session dan digabungkan ke `cart_items` saat pengguna login.
- `orders`: id, kode (unique, format `PJ-YYYYMMDD-XXXX`), user_id (fk), nama_penerima, telepon, alamat, zona_kirim (string), subtotal, ongkir, subsidi_ongkir, total (semua unsigned integer), status (`menunggu_bayar`, `dikemas`, `dikirim`, `selesai`, `dibatalkan`), dibayar_pada (nullable timestamp), timestamps.
- `order_items`: id, order_id (fk), product_id (fk, nullable on delete set null), umkm_profile_id (fk), nama_produk (snapshot), harga (snapshot), qty, timestamps.

Harga disimpan sebagai bilangan bulat rupiah. Format tampilan: `Rp450.000`. Buat helper atau Blade directive untuk itu.

## 4. Konfigurasi daerah (`config/daerah.php`)

Isi minimal: `nama_platform` ("Pesona Jogja"), `daerah` ("Daerah Istimewa Yogyakarta"), `dinas` ("Dinas Koperasi dan UMKM DIY"), `sponsor` ("Bank Pembangunan Daerah DIY"), `subsidi_persen` (50), `kontak_dinas` (data contoh), `zona` (array: Pulau Jawa 20000; Sumatera, Kalimantan, Sulawesi 40000; Indonesia timur 60000). Semua teks branding di Blade membaca dari sini. Tidak boleh ada nama daerah yang di-hardcode di view.

## 5. Halaman dan route

Publik: `/` (beranda), `/produk` (daftar, filter kategori, pencarian, paginasi), `/produk/{slug}` (detail), `/umkm/{id}` (profil UMKM dan produknya), `/mitra` (halaman info kemitraan UMKM, statis, tanpa formulir), `/masuk`, `/daftar`.

Pembeli: `/keranjang`, `/checkout`, `/pesanan` (riwayat), `/pesanan/{kode}` (detail dan tombol **"Bayar (simulasi)"**, mengubah status ke `dikemas` dan mengisi `dibayar_pada`).

Penjual `/penjual/...`: dasbor ringkas, `/penjual/produk` (CRUD + upload foto), `/penjual/pesanan` (ubah status dikemas, dikirim, selesai), `/penjual/profil`.

Admin `/admin/...`: dasbor, UMKM, produk (aktif/nonaktif), pesanan, kategori.

Super admin `/super/...`: dasbor ringkasan, pengguna (ubah role), daerah mitra (daftar statis contoh: DIY aktif, Jepara dan Pekalongan "persiapan").

Aturan akses pembeli (sudah diputuskan Mil): tamu boleh menjelajah katalog, melihat detail produk, dan mengisi keranjang **tanpa login**. Login atau daftar baru diwajibkan saat menekan tombol checkout; setelah berhasil, pengguna kembali ke checkout dan isi keranjang tamu digabungkan ke akunnya. **Tidak ada tombol "Daftar sebagai Pembeli" di beranda.** Tautan "Belum punya akun? Daftar" cukup ada di halaman masuk dan di layar login saat checkout. Halaman `/daftar` tetap ada dan hanya membuat akun pembeli.

Aturan checkout: ongkir dari zona yang dipilih (`config/daerah.php`), subsidi = `subsidi_persen` dari ongkir, `total = subtotal + ongkir - subsidi`. Pembayaran **hanya simulasi**; tidak ada gateway atau API ongkir. Stok berkurang saat order dibuat dan dikembalikan kalau dibatalkan. Gunakan transaksi database.

**Detail Tahap 3 (keranjang dan checkout), sudah diputuskan Mil:**
- Keranjang tamu disimpan di session dan digabung ke `cart_items` saat login atau daftar (qty digabung, dibatasi stok). Qty tidak boleh melebihi stok. Header menampilkan jumlah item yang benar. Halaman `/keranjang`: ubah qty, hapus item, subtotal, dan empty state berornamen gunungan.
- Tombol "Tambah ke Keranjang" di detail produk aktif (menggantikan "Segera Hadir"); nonaktif hanya jika stok 0.
- Checkout wajib login. Tamu yang menekan checkout diarahkan ke `/masuk` dengan pesan jelas dan kembali ke checkout setelah masuk atau daftar. Hanya role `pembeli` yang boleh checkout; role lain melihat pesan "Gunakan akun pembeli untuk berbelanja".
- Form checkout: nama penerima, telepon, alamat, zona pengiriman (dari `config/daerah.php`). Ringkasan: subtotal, ongkir, subsidi (`subsidi_persen` x ongkir), total. **Hitung ulang di server** saat order dibuat; jangan percaya angka dari browser. JavaScript biasa boleh dipakai untuk memperbarui ringkasan saat zona diganti (tanpa paket baru).
- Pembuatan order dalam satu transaksi database: kode `PJ-YYYYMMDD-XXXX` unik, status `menunggu_bayar`, `order_items` berisi snapshot nama dan harga, stok berkurang, keranjang dikosongkan. Jika stok tidak cukup saat checkout, batalkan transaksi dan tampilkan pesan jelas.
- `/pesanan` (riwayat milik pembeli yang login) dan `/pesanan/{kode}` (detail; hanya pemilik yang boleh melihat). Tombol "Bayar (simulasi)" mengubah status ke `dikemas` dan mengisi `dibayar_pada`, dengan keterangan bahwa pembayaran hanya simulasi.
- **Pembatalan pesanan tidak dibuat di Tahap 3.**
- Tulis `TahapTigaTest`: keranjang tamu, penggabungan saat login, perhitungan subsidi (contoh: produk Rp450.000 + ongkir Pulau Jawa Rp20.000 - subsidi Rp10.000 = Rp460.000), stok berkurang, akses pesanan milik orang lain ditolak, bayar simulasi. Semua tes lama harus tetap lulus.

Halaman produk dan beranda wajib menampilkan elemen yang menghubungkan ke ide bisnis: badge "Mitra Resmi Pemda" / "Terkurasi {dinas}", info subsidi ongkir, blok cerita budaya, slot banner sponsor BUMD, dan tombol bantuan layanan pelanggan (boleh tautan ke WhatsApp/placeholder).

## 6. Desain: tema gelap dengan ornamen Jawa

Tema **gelap**. Suasana: malam di pendopo keraton, hitam hangus dengan emas yang redup. Ornamen harus terasa berkarakter dan disiplin, bukan ditempel di mana-mana.

### Token warna (definisikan sebagai variabel CSS / konfigurasi Tailwind)

- `bg` #0F0D0C (hitam soga), `surface` #1A1614, `surface-2` #241D19, `line` #3A2F28
- `teks` #F1E8D8 (gading), `teks-redup` #A89B88
- `emas` #D4A84A (aksen utama, judul ornamen), `emas-redup` #8C6B2A
- `marun` #7F1D1D (tombol sekunder, badge), `soga` #8A4B2A
- Tombol utama: latar `emas`, teks `bg`. Pastikan kontras teks cukup (target WCAG AA).

### Tipografi

- Judul: **Cormorant Garamond** (serif). Isi: **Figtree**. Pasang lewat paket `@fontsource` (npm) supaya **tetap tampil tanpa internet** saat demo. Ini satu-satunya penambahan paket npm yang diizinkan selain bawaan.
- Panjang baris isi maksimal sekitar 70 karakter. Skala ukuran jelas dan konsisten.

### Ornamen (maksimal satu motif utama per section)

Aset SVG disimpan di `public/img/ornamen/` dan dipakai lewat komponen Blade:

1. **Kawung** (`kawung.svg`, pola ulang): latar halus dengan opasitas 4 sampai 8 persen di hero, footer, dan header halaman dalam. Komponen `<x-ornamen.kawung-bg>`.
2. **Gapura/regol** (`gapura.svg`): hanya untuk bingkai halaman masuk/daftar (tidak lagi di hero). Komponen `<x-ornamen.gapura>`.
2b. **Tugu Yogyakarta** (`tugu.png` atau `tugu.webp`): ilustrasi garis emas di tengah hero beranda, menggantikan gapura. Komponen `<x-ornamen.tugu>`.
2c. **Wayang** (`wayang.png` atau `wayang.webp`): satu figur wayang garis emas, ditampilkan di **kiri dan kanan** tugu (sisi kanan dicerminkan dengan CSS `scale-x-[-1]`, jangan bikin file kedua). Komponen `<x-ornamen.wayang>`.
3. **Gunungan (kayon) wayang** (`gunungan.svg`): elemen wayang yang simetris, dipakai sebagai pembatas section, ikon halaman kosong, dan indikator loading. Komponen `<x-ornamen.gunungan>`.
4. **Pembatas section** (`pembatas.svg`): garis emas dengan ornamen kecil di tengah. Komponen `<x-ornamen.pembatas>`.
5. **Sudut bingkai foto produk**: sudut ornamen kecil emas di kartu produk saat hover/fokus.

Aturan: dasbor penjual, admin, dan super admin **polos dan fungsional** (tabel dan form tanpa ornamen, hanya warna tema). Jangan menulis teks aksara Jawa kecuali teksnya sudah diverifikasi Mil. Jangan memakai motif batik klasik yang bernilai adat sebagai dekorasi utama tanpa persetujuan Mil. Selama aset SVG final belum ada, buat komponen dengan **placeholder sederhana** dan jangan menggambar ulang motif sendiri; Mil atau Claude akan menyuplai file SVG-nya.

### Halaman Mitra (`/mitra`)

Halaman statis, **tanpa formulir dan tanpa pembuatan akun penjual**. Isi (semua teks dari konsep bisnis, tidak mengarang fakta baru):
- Judul dan paragraf pembuka: platform resmi bekerja sama dengan Pemda, hanya UMKM terkurasi yang tayang.
- **Syarat:** UMKM lokal asli daerah; produk lolos kurasi mutu oleh {dinas}.
- **Alur:** pengajuan lewat dinas, kurasi mutu produk, onboarding (tim platform membantu menginput foto dan deskripsi produk), produk tayang di platform.
- **Manfaat:** jaminan autentisitas (status Mitra Resmi Pemda), subsidi ongkos kirim, layanan pelanggan terpusat oleh pengelola platform, promosi lewat kanal humas Pemda.
- **Kontak:** ambil dari `config/daerah.php` kunci `kontak_dinas` (nama unit, email, telepon). Isi dengan **data contoh yang jelas diberi label "contoh"**; jangan memakai nomor atau email yang tampak asli.
Tema dan ornamen sama dengan halaman publik lain (satu motif, pembatas section).

### Hero beranda

- **Susunan (keputusan Mil, menggantikan versi sebelumnya):** di bagian paling atas hero ada **satu baris ilustrasi sejajar**: wayang kiri, tugu di tengah, wayang kanan (cermin dari yang kiri). Ketiganya berada di baris yang sama dan **dasar bawahnya rata** (`flex items-end justify-center`). Tinggi tugu `clamp(160px, 26vh, 300px)`, tinggi tiap wayang sekitar 90 persen tinggi tugu; jarak antar ilustrasi secukupnya. Jangan memakai posisi `absolute` ke tepi layar untuk wayang.
- **Syarat tampilan pertama (wajib):** tanpa scroll, di layar 1366x768 dan 1920x1080, pengguna harus melihat baris ilustrasi, badge "Mitra Resmi", **judul utama (h1) secara penuh**, dan sebaiknya juga tombol utama. Kalau tidak muat, kecilkan ilustrasi dan kurangi jarak vertikal, **jangan** memotong atau menurunkan judul. Judul tidak boleh terdorong ke bawah layar oleh ilustrasi.
- Wayang dan tugu **hanya muncul di hero**. Jangan menaruh wayang di section lain (misalnya di samping kartu fitur); section lain memakai pembatas atau pola kawung saja.
- Opasitas ketiga ilustrasi cukup tinggi (sekitar 0.8 sampai 1) agar garis emasnya terlihat jelas. Pada lebar tablet (768 sampai 1023 px) wayang diperkecil, di bawah 768 px wayang disembunyikan dan hanya tugu yang tampil dengan tinggi kecil.
- Di ponsel: tampilkan tugu saja, sembunyikan kedua wayang (`hidden md:block`).
- File gambar ilustrasi berasal dari Mil dan **tidak boleh diubah atau digambar ulang** oleh agent. Letakkan di `public/img/ornamen/`. Kalau latar gambar masih gelap (belum transparan), pakai `mix-blend-mode: screen` supaya latarnya menyatu dengan tema; kalau sudah transparan, tidak perlu. Gunakan `loading="lazy"` di luar fold, `alt=""` dan `aria-hidden="true"` (dekoratif), serta batasi lebar agar tidak menggeser tata letak.
- Beranda **tidak boleh** memuat blok status teknis (misalnya "Status Fondasi Tahap 1", status sesi, atau daftar tautan uji role). Hapus blok itu. Rute dasbor sementara boleh tetap ada, hanya tidak ditautkan dari beranda.

### Header

- Ponsel (di bawah `sm`): hanya logo dengan nama platform pada satu baris (tidak boleh terpotong atau membungkus), ikon keranjang, dan tombol "Masuk". Teks tagline disembunyikan. Jangan menaruh dua tombol berdampingan yang membuat header sesak.
- Desktop: logo dengan tagline, navigasi, keranjang, "Masuk". Tautan "Daftar" tidak perlu di header (sudah ada di halaman masuk dan layar login checkout).
- Setelah login: nama, badge role, tombol "Keluar".

### Komponen UI

Header (logo, navigasi, keranjang), kartu produk, badge, tombol, input form, tabel dasbor, empty state (dengan gunungan), pesan flash, paginasi. Responsif sampai lebar ponsel, fokus keyboard terlihat, hormati `prefers-reduced-motion`. Animasi seperlunya, jangan menambah efek di semua elemen.

## 7. Foto produk dan data contoh

- Foto produk memakai **foto asli** yang disuplai Mil. Letakkan di `database/seeders/images/products/{slug}.jpg`. Seeder menyalinnya ke `storage/app/public/products` (jalankan `php artisan storage:link`).
- Kalau file foto belum ada, tampilkan **placeholder gelap berornamen** (jangan error). Agent **tidak boleh** mengunduh atau meng-hotlink foto dari internet. Foto harus milik Mil, dipotret dengan izin pemilik UMKM, atau berlisensi bebas yang sumbernya dicatat di `docs/kredit-foto.md`.
- Ukuran foto: sisi terpanjang 1600 px, usahakan di bawah 300 KB. Kartu produk memakai rasio konsisten (misalnya 4:5) dengan `object-fit: cover`.
- Seeder: 4 akun dev (`pembeli@pesonajogja.test`, `penjual@pesonajogja.test`, `admin@pesonajogja.test`, `super@pesonajogja.test`, password `password`, **khusus lokal**), 5 UMKM, 3 kategori, dan **tepat 12 produk** sesuai daftar di bawah. Jangan menambah atau mengubah produk, UMKM, atau harga di luar daftar ini. Akun `penjual@pesonajogja.test` dimiliki UMKM "Griya Batik Sekar".
- Nama UMKM, harga, dan cerita adalah **data contoh** (tampilkan keterangan di footer). Setiap produk diberi `cerita` 2 sampai 3 kalimat yang ringkas dan hanya menjelaskan bahan, proses pembuatan, atau kegunaan secara umum. **Jangan mengklaim fakta sejarah, tahun, atau asal-usul yang spesifik**; Mil akan meninjau teksnya.
- Foto belum tersedia. `foto_utama` dibiarkan `null` dan tampilan memakai placeholder gelap berornamen sampai Mil menaruh file foto bernama sesuai slug di `database/seeders/images/products/` (format `{slug}.jpg`).

| UMKM | Wilayah | Produk (slug, kategori, harga) |
|---|---|---|
| Griya Batik Sekar | Bantul | `kain-batik-tulis-kawung` Batik dan Tekstil Rp450.000; `kemeja-batik-cap` Batik dan Tekstil Rp175.000; `syal-batik` Batik dan Tekstil Rp85.000; `blangkon` Kerajinan Rp90.000 |
| Perak Arum | Kotagede, Yogyakarta | `cincin-perak-filigri-kotagede` Kerajinan Rp275.000 |
| Kriya Bantul Lestari | Bantul | `vas-gerabah-kasongan` Kerajinan Rp120.000; `wayang-kulit-mini` Kerajinan Rp185.000; `tas-anyaman-mendong` Kerajinan Rp95.000 |
| Dapur Oleh-oleh Jogja | Kota Yogyakarta | `bakpia-pathok-isi-20` Kuliner Rp65.000; `gudeg-kaleng` Kuliner Rp55.000 |
| Jajanan Ibu Tri | Bantul | `geplak-bantul` Kuliner Rp35.000; `yangko` Kuliner Rp30.000 |

Kategori: Batik dan Tekstil, Kerajinan, Kuliner. Stok contoh antara 5 dan 40 per produk, `berat_gram` masuk akal per jenis produk, semua `is_active = true`.

## 8. Urutan pengerjaan

Setiap tahap selesai bila halaman terkait jalan tanpa error, `migrate:fresh --seed` sukses, dan sudah di-commit.

1. **Hari 1 sampai 2, fondasi tampilan:** Tailwind + token warna, font offline, layout dasar (header, footer), komponen ornamen dengan placeholder, `config/daerah.php`, register/login/logout, middleware role.
2. **Hari 3 sampai 4, katalog:** semua migrasi dan model, seeder, beranda, daftar produk (filter, cari), detail produk, profil UMKM.
3. **Hari 5 sampai 6, transaksi:** keranjang, checkout dengan ongkir dan subsidi, pembuatan order, halaman sukses, riwayat pesanan, bayar simulasi.
4. **Hari 7 sampai 8, penjual:** dasbor penjual, CRUD produk dengan upload foto, pesanan masuk dan ubah status.
5. **Hari 9, admin dan super admin:** halaman sederhana sesuai bagian 2.
6. **Hari 10 sampai 11, poles:** pasang SVG ornamen final, foto asli, empty state, responsif, aksesibilitas, perapian teks.
7. **Hari 12, siap demo:** database demo bersih (`migrate:fresh --seed`), cek skenario demo (bagian 9), siapkan **rekaman layar cadangan** kalau demo langsung bermasalah.
8. **Hari 13 sampai 14, penyangga:** hanya perbaikan bug dan latihan presentasi. Tidak ada fitur baru.

## 9. Skenario demo (sekitar 5 menit)

1. Beranda: jelaskan nilai Mitra Resmi Pemda, kurasi, ornamen daerah, dan slot sponsor BUMD.
2. Buka detail produk: tunjukkan cerita budaya dan badge terkurasi.
3. Tambah ke keranjang, checkout: tunjukkan subsidi ongkir mengurangi total.
4. Bayar simulasi, lihat riwayat pesanan.
5. Masuk sebagai penjual: pesanan masuk, ubah status, tambah produk.
6. Masuk sebagai admin lalu super admin: tunjukkan peran Pemda dan pengelola pusat. Sebutkan bahwa ganti `config/daerah.php` sudah cukup untuk daerah lain.

## 10. Di luar scope

Payment gateway sungguhan, API ongkir, alur kurasi/persetujuan UMKM, perhitungan komisi, manajemen sponsor, multi-tenant sungguhan, notifikasi email/WhatsApp, deployment online.

## 11. Pertanyaan terbuka (tanyakan ke Mil bila relevan)

- Kemitraan sudah diputuskan: halaman info statis `/mitra`, tanpa formulir. Akun penjual dibuat lewat seeder atau admin, tidak ada pendaftaran penjual mandiri.
- Jumlah dan sumber foto produk asli yang akan disuplai.
- Aset ilustrasi tugu dan wayang disuplai Mil; ornamen lain (kawung, pembatas, gunungan, sudut) masih placeholder.
