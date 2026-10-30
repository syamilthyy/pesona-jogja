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

Catatan: pembagian admin vs super_admin di atas adalah tafsiran dan **belum dikonfirmasi Mil**. Jangan membangun fitur tambahan di luar tabel ini.

## 3. Skema database

Gunakan migrasi Laravel, foreign key dengan `constrained()`, dan `onDelete` yang masuk akal.

- `users`: id, name, email (unique), password, role (default `pembeli`), phone (nullable), timestamps.
- `umkm_profiles`: id, user_id (unique, fk), nama_usaha, wilayah (kabupaten/kecamatan, string), alamat, deskripsi (text), logo_path (nullable), is_curated (boolean, default true), timestamps.
- `categories`: id, nama, slug (unique).
- `products`: id, umkm_profile_id (fk), category_id (fk), nama, slug (unique), deskripsi (text), cerita (text, storytelling budaya), harga (unsigned integer, rupiah), stok (unsigned integer), berat_gram (unsigned integer), foto_utama (string, nullable), is_active (boolean, default true), timestamps.
- `product_images`: id, product_id (fk), path, urutan (unsigned tinyint). Opsional, foto tambahan.
- `cart_items`: id, user_id (fk), product_id (fk), qty (unsigned), unique(user_id, product_id), timestamps.
- `orders`: id, kode (unique, format `PJ-YYYYMMDD-XXXX`), user_id (fk), nama_penerima, telepon, alamat, zona_kirim (string), subtotal, ongkir, subsidi_ongkir, total (semua unsigned integer), status (`menunggu_bayar`, `dikemas`, `dikirim`, `selesai`, `dibatalkan`), dibayar_pada (nullable timestamp), timestamps.
- `order_items`: id, order_id (fk), product_id (fk, nullable on delete set null), umkm_profile_id (fk), nama_produk (snapshot), harga (snapshot), qty, timestamps.

Harga disimpan sebagai bilangan bulat rupiah. Format tampilan: `Rp450.000`. Buat helper atau Blade directive untuk itu.

## 4. Konfigurasi daerah (`config/daerah.php`)

Isi minimal: `nama_platform` ("Pesona Jogja"), `daerah` ("Daerah Istimewa Yogyakarta"), `dinas` ("Dinas Koperasi dan UMKM DIY"), `sponsor` ("Bank Pembangunan Daerah DIY"), `subsidi_persen` (50), `zona` (array: Pulau Jawa 20000; Sumatera, Kalimantan, Sulawesi 40000; Indonesia timur 60000). Semua teks branding di Blade membaca dari sini. Tidak boleh ada nama daerah yang di-hardcode di view.

## 5. Halaman dan route

Publik: `/` (beranda), `/produk` (daftar, filter kategori, pencarian, paginasi), `/produk/{slug}` (detail), `/umkm/{id}` (profil UMKM dan produknya), `/masuk`, `/daftar`.

Pembeli: `/keranjang`, `/checkout`, `/pesanan` (riwayat), `/pesanan/{kode}` (detail dan tombol **"Bayar (simulasi)"**, mengubah status ke `dikemas` dan mengisi `dibayar_pada`).

Penjual `/penjual/...`: dasbor ringkas, `/penjual/produk` (CRUD + upload foto), `/penjual/pesanan` (ubah status dikemas, dikirim, selesai), `/penjual/profil`.

Admin `/admin/...`: dasbor, UMKM, produk (aktif/nonaktif), pesanan, kategori.

Super admin `/super/...`: dasbor ringkasan, pengguna (ubah role), daerah mitra (daftar statis contoh: DIY aktif, Jepara dan Pekalongan "persiapan").

Aturan checkout: ongkir dari zona yang dipilih (`config/daerah.php`), subsidi = `subsidi_persen` dari ongkir, `total = subtotal + ongkir - subsidi`. Pembayaran **hanya simulasi**; tidak ada gateway atau API ongkir. Stok berkurang saat order dibuat dan dikembalikan kalau dibatalkan. Gunakan transaksi database.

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
2. **Gapura/regol** (`gapura.svg`): siluet garis emas tipis di hero beranda, dan bingkai di halaman masuk/daftar. Komponen `<x-ornamen.gapura>`.
3. **Gunungan (kayon) wayang** (`gunungan.svg`): elemen wayang yang simetris, dipakai sebagai pembatas section, ikon halaman kosong, dan indikator loading. Komponen `<x-ornamen.gunungan>`.
4. **Pembatas section** (`pembatas.svg`): garis emas dengan ornamen kecil di tengah. Komponen `<x-ornamen.pembatas>`.
5. **Sudut bingkai foto produk**: sudut ornamen kecil emas di kartu produk saat hover/fokus.

Aturan: dasbor penjual, admin, dan super admin **polos dan fungsional** (tabel dan form tanpa ornamen, hanya warna tema). Jangan menulis teks aksara Jawa kecuali teksnya sudah diverifikasi Mil. Jangan memakai motif batik klasik yang bernilai adat sebagai dekorasi utama tanpa persetujuan Mil. Selama aset SVG final belum ada, buat komponen dengan **placeholder sederhana** dan jangan menggambar ulang motif sendiri; Mil atau Claude akan menyuplai file SVG-nya.

### Komponen UI

Header (logo, navigasi, keranjang), kartu produk, badge, tombol, input form, tabel dasbor, empty state (dengan gunungan), pesan flash, paginasi. Responsif sampai lebar ponsel, fokus keyboard terlihat, hormati `prefers-reduced-motion`. Animasi seperlunya, jangan menambah efek di semua elemen.

## 7. Foto produk dan data contoh

- Foto produk memakai **foto asli** yang disuplai Mil. Letakkan di `database/seeders/images/products/{slug}.jpg`. Seeder menyalinnya ke `storage/app/public/products` (jalankan `php artisan storage:link`).
- Kalau file foto belum ada, tampilkan **placeholder gelap berornamen** (jangan error). Agent **tidak boleh** mengunduh atau meng-hotlink foto dari internet. Foto harus milik Mil, dipotret dengan izin pemilik UMKM, atau berlisensi bebas yang sumbernya dicatat di `docs/kredit-foto.md`.
- Ukuran foto: sisi terpanjang 1600 px, usahakan di bawah 300 KB. Kartu produk memakai rasio konsisten (misalnya 4:5) dengan `object-fit: cover`.
- Seeder: 4 akun dev (`pembeli@pesonajogja.test`, `penjual@pesonajogja.test`, `admin@pesonajogja.test`, `super@pesonajogja.test`, password `password`, **khusus lokal**), 4 sampai 5 UMKM, 3 kategori (Batik dan Tekstil, Kerajinan, Kuliner), dan 12 produk khas Yogyakarta. Contoh produk: batik tulis, cincin perak filigri Kotagede, vas gerabah Kasongan, wayang kulit mini, bakpia, geplak, gudeg kaleng, tas anyaman mendong. Nama UMKM, harga, dan cerita produk adalah **data contoh**; tampilkan keterangan "data contoh" di footer. Teks cerita produk harus ringkas dan tidak mengklaim fakta sejarah yang belum diverifikasi.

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

- Konfirmasi arti admin vs super_admin (bagian 2).
- Jumlah dan sumber foto produk asli yang akan disuplai.
- Aset SVG ornamen final (siapa yang membuat).
- Apakah Tailwind sudah final (usulan, belum dikonfirmasi).
