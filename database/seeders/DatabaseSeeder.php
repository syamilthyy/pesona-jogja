<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\UmkmProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Dev & Penjual (SPEC.md bagian 7 + 4 akun penjual tambahan sesuai instruksi Mil)
        $accounts = [
            'pembeli' => [
                'name' => 'Budi Santoso',
                'email' => 'pembeli@pesonajogja.test',
                'password' => Hash::make('password'),
                'role' => 'pembeli',
                'phone' => '081234567890',
            ],
            'penjual1' => [
                'name' => 'Pak Joko Suryo',
                'email' => 'penjual@pesonajogja.test',
                'password' => Hash::make('password'),
                'role' => 'penjual',
                'phone' => '081234567891',
            ],
            'admin' => [
                'name' => 'Admin Dinas Koperasi DIY',
                'email' => 'admin@pesonajogja.test',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567892',
            ],
            'super' => [
                'name' => 'Pengelola Pusat Pesona Daerah',
                'email' => 'super@pesonajogja.test',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'phone' => '081234567893',
            ],
            'penjual2' => [
                'name' => 'Bu Arum Filigri',
                'email' => 'penjual2@pesonajogja.test',
                'password' => Hash::make('password'),
                'role' => 'penjual',
                'phone' => '081234567894',
            ],
            'penjual3' => [
                'name' => 'Pak Bambang Lestari',
                'email' => 'penjual3@pesonajogja.test',
                'password' => Hash::make('password'),
                'role' => 'penjual',
                'phone' => '081234567895',
            ],
            'penjual4' => [
                'name' => 'Ibu Ratna Dapur',
                'email' => 'penjual4@pesonajogja.test',
                'password' => Hash::make('password'),
                'role' => 'penjual',
                'phone' => '081234567896',
            ],
            'penjual5' => [
                'name' => 'Ibu Tri Handayani',
                'email' => 'penjual5@pesonajogja.test',
                'password' => Hash::make('password'),
                'role' => 'penjual',
                'phone' => '081234567897',
            ],
        ];

        $users = [];
        foreach ($accounts as $key => $data) {
            $users[$key] = User::updateOrCreate(
                ['email' => $data['email']],
                $data
            );
        }

        // Tambah contoh alamat pengiriman terstruktur untuk akun pembeli demo (SPEC_UAS)
        \App\Models\UserAddress::updateOrCreate(
            [
                'user_id' => $users['pembeli']->id,
                'label' => 'Rumah Utama',
            ],
            [
                'nama_penerima' => 'Budi Santoso',
                'telepon' => '081234567890',
                'provinsi' => 'DI Yogyakarta',
                'kota' => 'Kota Yogyakarta',
                'kecamatan' => 'Danurejan',
                'kode_pos' => '55213',
                'alamat_jalan' => 'Jl. Malioboro No. 45 RT 02 / RW 04',
                'patokan' => 'Depan Hotel Grand Malioboro',
                'is_utama' => true,
            ]
        );

        \App\Models\UserAddress::updateOrCreate(
            [
                'user_id' => $users['pembeli']->id,
                'label' => 'Kantor Cabang',
            ],
            [
                'nama_penerima' => 'Budi Santoso (Kantor)',
                'telepon' => '081234567890',
                'provinsi' => 'Jawa Barat',
                'kota' => 'Kota Bandung',
                'kecamatan' => 'Coblong',
                'kode_pos' => '40132',
                'alamat_jalan' => 'Jl. Ir. H. Juanda No. 102 (Dago)',
                'patokan' => 'Gedung Wisma Dago Lt. 2',
                'is_utama' => false,
            ]
        );

        // 2. Kategori (SPEC.md bagian 7: Batik dan Tekstil, Kerajinan, Kuliner)
        $categoriesData = [
            ['nama' => 'Batik dan Tekstil', 'slug' => 'batik-dan-tekstil'],
            ['nama' => 'Kerajinan', 'slug' => 'kerajinan'],
            ['nama' => 'Kuliner', 'slug' => 'kuliner'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        // 3. 5 UMKM Profiles (SPEC.md bagian 7)
        $umkmData = [
            [
                'user_id' => $users['penjual1']->id,
                'nama_usaha' => 'Griya Batik Sekar',
                'wilayah' => 'Bantul',
                'alamat' => 'Jl. Imogiri Timur Km. 11, Bantul, D.I. Yogyakarta',
                'deskripsi' => 'Bengkel kriya batik tulis dan cap tradisional dengan pewarna alami dan motif klasik mataraman yang dikerjakan oleh para pembatik lokal Bantul.',
                'is_curated' => true,
            ],
            [
                'user_id' => $users['penjual2']->id,
                'nama_usaha' => 'Perak Arum',
                'wilayah' => 'Kotagede, Yogyakarta',
                'alamat' => 'Jl. Kemasan No. 45, Kotagede, Kota Yogyakarta, D.I. Yogyakarta',
                'deskripsi' => 'Pengrajin perak filigri warisan turun-temurun Kotagede yang memadukan kehalusan jalinan benang perak dengan ornamen klasik khas Yogyakarta.',
                'is_curated' => true,
            ],
            [
                'user_id' => $users['penjual3']->id,
                'nama_usaha' => 'Kriya Bantul Lestari',
                'wilayah' => 'Bantul',
                'alamat' => 'Jl. Kasongan No. 18, Kasihan, Bantul, D.I. Yogyakarta',
                'deskripsi' => 'Komunitas perajin gerabah bakar, wayang kulit tatah sungging, dan anyaman serat alam mendong yang menjaga mutu kerajinan asli pedesaan Bantul.',
                'is_curated' => true,
            ],
            [
                'user_id' => $users['penjual4']->id,
                'nama_usaha' => 'Dapur Oleh-oleh Jogja',
                'wilayah' => 'Kota Yogyakarta',
                'alamat' => 'Jl. Pathok No. 22, Ngampilan, Kota Yogyakarta, D.I. Yogyakarta',
                'deskripsi' => 'Produsen panganan khas Yogyakarta dengan resep otentik, memproduksi bakpia basah tradisional dan gudeg basah kemas kaleng higienis siap santap.',
                'is_curated' => true,
            ],
            [
                'user_id' => $users['penjual5']->id,
                'nama_usaha' => 'Jajanan Ibu Tri',
                'wilayah' => 'Bantul',
                'alamat' => 'Jl. Jenderal Sudirman No. 80, Bantul, D.I. Yogyakarta',
                'deskripsi' => 'Rumah produksi camilan manis legendaris khas Bantul seperti geplak kelapa aneka warna dan yangko lembut dengan bahan baku kelapa lokal pilihan.',
                'is_curated' => true,
            ],
        ];

        $umkms = [];
        foreach ($umkmData as $u) {
            $umkms[$u['nama_usaha']] = UmkmProfile::updateOrCreate(
                ['user_id' => $u['user_id']],
                $u
            );
        }

        // Siapkan direktori storage/products jika foto disuplai
        Storage::disk('public')->makeDirectory('products');
        $seedImagesDir = database_path('seeders/images/products');

        // 4. Tepat 12 Produk sesuai tabel SPEC.md bagian 7
        $productsData = [
            // UMKM: Griya Batik Sekar (4 produk)
            [
                'umkm' => 'Griya Batik Sekar',
                'kategori' => 'batik-dan-tekstil',
                'nama' => 'Kain Batik Tulis Motif Kawung',
                'slug' => 'kain-batik-tulis-kawung',
                'deskripsi' => 'Kain mori katun primissima berukuran 2,2 meter dengan motif kawung yang dibatik secara tulis tangan menggunakan malam alami.',
                'cerita' => 'Dibuat menggunakan canting tembaga tradisional dengan lilin malam panas di atas kain katun pilihan. Setiap goresan motif membutuhkan ketelitian tinggi serta proses pewarnaan berulang untuk menghasilkan detail yang rapi dan tahan lama.',
                'harga' => 450000,
                'stok' => 12,
                'berat_gram' => 350,
            ],
            [
                'umkm' => 'Griya Batik Sekar',
                'kategori' => 'batik-dan-tekstil',
                'nama' => 'Kemeja Batik Cap Lengan Pendek',
                'slug' => 'kemeja-batik-cap',
                'deskripsi' => 'Kemeja pria berbahan katun adem dengan motif cap tradisional, cocok untuk busana kasual maupun menghadiri acara formal.',
                'cerita' => 'Proses pengecapan dilakukan secara teliti di atas kain katun berkualitas dengan canting cap tembaga. Pola motif tertata simetris menghasilkan busana yang nyaman dikenakan untuk berbagai kegiatan sehari-hari.',
                'harga' => 175000,
                'stok' => 20,
                'berat_gram' => 250,
            ],
            [
                'umkm' => 'Griya Batik Sekar',
                'kategori' => 'batik-dan-tekstil',
                'nama' => 'Syal Batik Katun Lembut',
                'slug' => 'syal-batik',
                'deskripsi' => 'Selendang aksesoris berbahan katun ringan dengan aksen rumbai halus dan sentuhan motif klasik Yogyakarta.',
                'cerita' => 'Dirancang sebagai pelengkap busana yang fleksibel dan mudah dipadukan dengan berbagai pakaian. Kain diproses dengan pewarnaan ramah lingkungan agar warna tetap awet dan lembut di kulit.',
                'harga' => 85000,
                'stok' => 25,
                'berat_gram' => 120,
            ],
            [
                'umkm' => 'Griya Batik Sekar',
                'kategori' => 'kerajinan',
                'nama' => 'Blangkon Gaya Yogyakarta',
                'slug' => 'blangkon',
                'deskripsi' => 'Penutup kepala tradisional berbahan kain batik lipit halus dengan struktur mondolan yang kokoh dan nyaman dipakai.',
                'cerita' => 'Dirangkai dari lipatan kain batik pilihan dengan teknik jahit tangan yang teliti pada bagian rangkanya. Menghadirkan siluet busana adat yang rapi serta nyaman dikenakan untuk upacara maupun pentas budaya.',
                'harga' => 90000,
                'stok' => 15,
                'berat_gram' => 180,
            ],

            // 4 Produk Batik Baru Tambahan Griya Batik Sekar (Tahap 6 - Poles)
            [
                'umkm' => 'Griya Batik Sekar',
                'kategori' => 'batik-dan-tekstil',
                'nama' => 'Batik Parang',
                'slug' => 'batik-parang',
                'deskripsi' => 'Kain batik katun mori primissima halus dengan motif parang klasik khas Bantul yang sarat wibawa.',
                'cerita' => 'Motif parang klasik yang melambangkan semangat pantang menyerah. Dibuat dengan teliti oleh pengrajin Bantul.',
                'harga' => 350000,
                'stok' => 18,
                'berat_gram' => 250,
                'foto_utama' => 'batik-parang.webp',
            ],
            [
                'umkm' => 'Griya Batik Sekar',
                'kategori' => 'batik-dan-tekstil',
                'nama' => 'Batik Semen Rama',
                'slug' => 'batik-semen-rama',
                'deskripsi' => 'Kain batik tulis motif semen rama yang sarat filosofi harmoni alam semesta dan keluhuran budi.',
                'cerita' => 'Motif semen yang sarat makna filosofis tentang kehidupan yang semi atau tumbuh. Cocok untuk acara formal.',
                'harga' => 400000,
                'stok' => 15,
                'berat_gram' => 250,
                'foto_utama' => 'batik-semen-rama.jpg',
            ],
            [
                'umkm' => 'Griya Batik Sekar',
                'kategori' => 'batik-dan-tekstil',
                'nama' => 'Batik Nitik',
                'slug' => 'batik-nitik',
                'deskripsi' => 'Kain batik tradisional dengan motif geometris nitik menyerupai anyaman tenun yang dibuat dengan canting cawuk.',
                'cerita' => 'Teknik membatik unik yang menghasilkan motif geometris kecil-kecil menyerupai tenun. Klasik dan elegan.',
                'harga' => 300000,
                'stok' => 22,
                'berat_gram' => 250,
                'foto_utama' => 'batik-nitik.jpg',
            ],
            [
                'umkm' => 'Griya Batik Sekar',
                'kategori' => 'batik-dan-tekstil',
                'nama' => 'Batik Truntum',
                'slug' => 'batik-truntum',
                'deskripsi' => 'Kain batik bermotif kuntum bunga tanjung bertaburan pada dasar gelap, melambangkan ketulusan cinta abadi.',
                'cerita' => 'Motif truntum yang bermakna cinta yang tumbuh kembali. Sering digunakan dalam prosesi pernikahan adat Jawa.',
                'harga' => 320000,
                'stok' => 16,
                'berat_gram' => 250,
                'foto_utama' => 'batik-truntum.jpeg',
            ],

            // UMKM: Perak Arum (1 produk)
            [
                'umkm' => 'Perak Arum',
                'kategori' => 'kerajinan',
                'nama' => 'Cincin Perak Filigri Kotagede',
                'slug' => 'cincin-perak-filigri-kotagede',
                'deskripsi' => 'Cincin wanita berbahan perak kadar 925 dengan ukiran kawat filigri halus buatan tangan pengrajin Kotagede.',
                'cerita' => 'Dibuat dari kawat perak murni yang dipilin dan ditata menyerupai renda logam halus oleh tangan perajin berpengalaman. Permukaan perak dipoles lembut agar berkilau anggun dan tidak mudah kusam saat dikenakan.',
                'harga' => 275000,
                'stok' => 8,
                'berat_gram' => 15,
            ],

            // UMKM: Kriya Bantul Lestari (3 produk)
            [
                'umkm' => 'Kriya Bantul Lestari',
                'kategori' => 'kerajinan',
                'nama' => 'Vas Gerabah Kasongan',
                'slug' => 'vas-gerabah-kasongan',
                'deskripsi' => 'Vas bunga hias meja berbahan tanah liat lokal Kasongan dengan finishing cat tanah alami dan tekstur ukir sederhana.',
                'cerita' => 'Dibentuk dari tanah liat berkualitas melalui proses putar tangan tradisional kemudian dibakar pada suhu yang tepat. Menghasilkan perabot dekorasi bernuansa hangat dan alami untuk mempercantik sudut ruangan Anda.',
                'harga' => 120000,
                'stok' => 10,
                'berat_gram' => 1200,
            ],
            [
                'umkm' => 'Kriya Bantul Lestari',
                'kategori' => 'kerajinan',
                'nama' => 'Wayang Kulit Mini Hiasan',
                'slug' => 'wayang-kulit-mini',
                'deskripsi' => 'Tokoh wayang kulit ukuran mini berbahan kulit kerbau asli dengan tatah sungging halus lengkap dengan dudukan kayu jati.',
                'cerita' => 'Setiap helai ornamen wayang dipahat secara cermat pada lembaran kulit kerbau lalu disungging dengan cat warna pilihan. Dilengkapi penyangga kayu padat sehingga siap dipajang sebagai cinderamata seni berharga.',
                'harga' => 185000,
                'stok' => 14,
                'berat_gram' => 250,
            ],
            [
                'umkm' => 'Kriya Bantul Lestari',
                'kategori' => 'kerajinan',
                'nama' => 'Tas Anyaman Mendong',
                'slug' => 'tas-anyaman-mendong',
                'deskripsi' => 'Tas jinjing ramah lingkungan dari serat tanaman mendong kering dengan tali pegangan kulit sintetis yang kuat.',
                'cerita' => 'Batang mendong dikeringkan alami lalu dianyam rapat oleh kelompok perajin terampil di perdesaan Bantul. Menghasilkan tas fungsional yang ringan, kuat, dan mendukung gaya hidup ramah lingkungan.',
                'harga' => 95000,
                'stok' => 18,
                'berat_gram' => 300,
            ],

            // UMKM: Dapur Oleh-oleh Jogja (2 produk)
            [
                'umkm' => 'Dapur Oleh-oleh Jogja',
                'kategori' => 'kuliner',
                'nama' => 'Bakpia Pathok Kacang Hijau Isi 20',
                'slug' => 'bakpia-pathok-isi-20',
                'deskripsi' => 'Bakpia basah khas Pathok dengan isian pasta kacang hijau manis legit dan kulit renyah berlapis, isi 20 butir per kotak.',
                'cerita' => 'Dibuat dari kacang hijau murni yang dimasak perlahan hingga kalis lalu dibalut adonan tepung terigu pilihan. Dipanggang harian dengan suhu merata untuk menjaga kelembutan tekstur dan kesegaran rasa oleh-oleh.',
                'harga' => 65000,
                'stok' => 35,
                'berat_gram' => 550,
            ],
            [
                'umkm' => 'Dapur Oleh-oleh Jogja',
                'kategori' => 'kuliner',
                'nama' => 'Gudeg Kaleng Khas Jogja',
                'slug' => 'gudeg-kaleng',
                'deskripsi' => 'Olahan nangka muda bumbu areh santan gurih lengkap dengan telur dan suwir ayam dalam kemasan kaleng steril tahan lama tanpa bahan pengawet.',
                'cerita' => 'Dimasak menggunakan bumbu rempah tradisional dan santan kelapa kental dalam kuali tanah hingga bumbu meresap sempurna. Proses sterilisasi higienis menjaga keaslian rasa gurih manis khas gudeg sehingga aman dibawa bepergian jauh.',
                'harga' => 55000,
                'stok' => 40,
                'berat_gram' => 350,
            ],

            // UMKM: Jajanan Ibu Tri (2 produk)
            [
                'umkm' => 'Jajanan Ibu Tri',
                'kategori' => 'kuliner',
                'nama' => 'Geplak Kelapa Manis Bantul',
                'slug' => 'geplak-bantul',
                'deskripsi' => 'Camilan tradisional legit berbahan parutan kelapa segar dan gula tebu asli dengan aneka aroma alami, dikemas dalam besek bambu 500 gram.',
                'cerita' => 'Dibuat dari parutan kelapa setengah tua yang dimasak bersama adonan gula asli hingga berserat kenyal dan manis pas. Dikemas rapi menggunakan besek anyaman bambu tradisional yang menambah kesan cinderamata khas daerah.',
                'harga' => 35000,
                'stok' => 30,
                'berat_gram' => 500,
            ],
            [
                'umkm' => 'Jajanan Ibu Tri',
                'kategori' => 'kuliner',
                'nama' => 'Yangko Manis Kenyal Kotagede',
                'slug' => 'yangko',
                'deskripsi' => 'Kue kenyal bertabur tepung ketan halus dengan isian cincangan kacang tanah gurih beraroma harum, isi 24 potong per kotak.',
                'cerita' => 'Adonan tepung ketan diolah bersama sirup gula lembut lalu diisi remah kacang sangrai yang harum gurih. Ditaburi tepung ketan panggang agar tidak lengket dan nyaman dinikmati bersama seduhan teh hangat.',
                'harga' => 30000,
                'stok' => 28,
                'berat_gram' => 450,
            ],
        ];

        $fotoProdukDir = public_path('img/foto_produk');

        $sourceMap = [
            'kain-batik-tulis-kawung.jpg' => 'Batik-Kawung.jpg',
            'kemeja-batik-cap.jpg' => 'Kemeja-Batik-Cap.jpg',
            'blangkon.jpg' => 'Blangkon.jpeg',
            'cincin-perak-filigri-kotagede.jpg' => 'cincin filigri kotagede.jpeg',
            'vas-gerabah-kasongan.jpg' => 'Vas gerabah kasongan.jpeg',
            'wayang-kulit-mini.jpg' => 'wayang kulit.jpg',
            'tas-anyaman-mendong.jpg' => 'Anyaman mendong.jpeg',
            'bakpia-pathok-isi-20.jpg' => 'Bakpia pathok.jpeg',
            'gudeg-kaleng.jpg' => 'Gudeg kaleng.jpeg',
            'geplak-bantul.jpg' => 'Geplak bantul.jpeg',
            'yangko.jpg' => 'Yangko.jpeg',
            'batik-parang.webp' => 'Batik-Parang.webp',
            'batik-semen-rama.jpg' => 'Batik-Semen-Rama.jpg',
            'batik-nitik.jpg' => 'Batik-Nitik.jpg',
            'batik-truntum.jpeg' => 'Batik-Truntum.jpeg',
        ];

        foreach ($productsData as $item) {
            // Field foto_utama terisi {slug}.jpg atau ekstensi khusus (.webp/.jpeg) sesuai instruksi Mil
            $fotoUtama = $item['foto_utama'] ?? ($item['slug'] . '.jpg');

            // Salin foto dari folder sumber public/img/foto_produk atau seeders ke storage jika tersedia
            if (isset($sourceMap[$fotoUtama])) {
                $sourceFile = $fotoProdukDir . '/' . $sourceMap[$fotoUtama];
                if (File::exists($sourceFile)) {
                    Storage::disk('public')->put('products/' . $fotoUtama, File::get($sourceFile));
                }
            } elseif (File::exists($seedImagesDir . '/' . $fotoUtama)) {
                Storage::disk('public')->put('products/' . $fotoUtama, File::get($seedImagesDir . '/' . $fotoUtama));
            }

            Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'umkm_profile_id' => $umkms[$item['umkm']]->id,
                    'category_id' => $categories[$item['kategori']]->id,
                    'nama' => $item['nama'],
                    'deskripsi' => $item['deskripsi'],
                    'cerita' => $item['cerita'],
                    'harga' => $item['harga'],
                    'stok' => $item['stok'],
                    'berat_gram' => $item['berat_gram'],
                    'foto_utama' => $fotoUtama,
                    'is_active' => true,
                ]
            );
        }
    }
}
