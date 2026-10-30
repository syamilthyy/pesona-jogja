# AGENTS.md: Pesona Jogja

Spesifikasi lengkap ada di `SPEC.md` (root proyek). **Baca SPEC.md sepenuhnya di awal setiap sesi** sebelum menulis kode. Kalau ada hal yang tidak tertulis, tanyakan ke Mil, jangan berasumsi.

## Aturan inti

- Stack: Laravel 12, PHP 8.3, MySQL 8.4, Blade + Tailwind (Vite), Node 22. Windows + Laragon, URL `http://pesona-jogja.test`, database `pesona_jogja`.
- Kerjakan **satu tahap per sesi** (SPEC.md bagian 8). Mulai dengan rencana singkat, tunggu persetujuan Mil, baru tulis kode.
- Selesai satu tahap: jalankan `php artisan migrate:fresh --seed`, buka halaman yang berubah, pastikan tidak ada error, `git commit` dengan pesan jelas, lalu **berhenti** dan lapor: apa yang selesai, apa yang belum, apa yang perlu dicek Mil.
- Dilarang tanpa izin Mil: mengubah `.env`, memasang paket Composer/npm di luar SPEC.md, menghapus migrasi yang sudah dijalankan, mengunduh atau hotlink gambar dari internet.
- Autentikasi ditulis manual, tanpa starter kit.
- Seluruh teks antarmuka berbahasa Indonesia, kalimat biasa, tombol memakai kata kerja jelas, pesan error menjelaskan cara memperbaiki.
- Tema gelap dan ornamen mengikuti SPEC.md bagian 6. Dasbor penjual, admin, dan super admin polos tanpa ornamen. Jangan menggambar ulang motif SVG; pakai placeholder sampai file final disuplai.
- Semua nama dan teks branding dibaca dari `config/daerah.php`, tidak ada nama daerah yang di-hardcode di view.
- Perintah terminal ditulis untuk Windows (CMD/PowerShell di Laragon).

## Hemat kuota

- Perubahan kecil dan terarah. Jangan menulis ulang file yang sudah benar.
- Jangan menjalankan perintah yang mahal tanpa perlu (misalnya build ulang berulang kali).
- Kalau macet lebih dari dua kali percobaan pada masalah yang sama, berhenti dan jelaskan masalahnya ke Mil.
