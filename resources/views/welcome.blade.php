<x-layouts.app title="Beranda">
    {{-- Styling ukuran responsif hero sesuai SPEC.md:
         - Desktop (>=1024px): tugu clamp(160px, 26vh, 300px), wayang 90% tugu
         - Tablet (768-1023px): wayang diperkecil, tugu proporsional
         - Ponsel (<768px): wayang disembunyikan, tugu tampil dengan tinggi kecil --}}
    <style>
        .hero-tugu-img {
            height: clamp(105px, 16vh, 135px);
        }
        .hero-wayang-img {
            height: 0;
        }
        @media (min-width: 768px) {
            .hero-tugu-img {
                height: clamp(140px, 20vh, 200px);
            }
            .hero-wayang-img {
                height: clamp(105px, 15vh, 150px);
            }
        }
        @media (min-width: 1024px) {
            .hero-tugu-img {
                height: clamp(160px, 26vh, 300px);
            }
            .hero-wayang-img {
                height: calc(clamp(160px, 26vh, 300px) * 0.9);
            }
        }
    </style>

    <!-- Hero Section (Satu baris ilustrasi sejajar: wayang kiri, tugu di tengah, wayang kanan cermin, dasar bawah rata) -->
    <section class="relative pt-6 sm:pt-8 lg:pt-10 pb-12 sm:pb-16 lg:pb-20 overflow-hidden border-b border-line">
        <!-- Pola Kawung Halus -->
        <x-ornamen.kawung-bg opacity="opacity-6" />

        <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center z-10">
            <!-- Satu Baris Ilustrasi Sejajar (Dasar Bawah Rata) -->
            <div class="flex items-end justify-center gap-1 sm:gap-2 md:gap-4 lg:gap-6 mb-4 sm:mb-5 select-none">
                <!-- Wayang Kiri (Sembunyi di Ponsel, diperkecil di tablet) -->
                <div class="hidden md:flex items-end justify-center">
                    <x-ornamen.wayang class="hero-wayang-img w-auto max-w-[22vw] lg:max-w-[280px] object-contain opacity-90 lg:opacity-100 drop-shadow-[0_8px_20px_rgba(212,168,74,0.12)]" />
                </div>

                <!-- Tugu Yogyakarta (Tengah, Terbesar, tinggi kecil di ponsel) -->
                <div class="flex items-end justify-center">
                    <x-ornamen.tugu class="hero-tugu-img w-auto max-w-[50vw] sm:max-w-[40vw] md:max-w-[340px] object-contain opacity-95 lg:opacity-100 drop-shadow-[0_10px_25px_rgba(212,168,74,0.2)]" />
                </div>

                <!-- Wayang Kanan (Dicerminkan CSS, Sembunyi di Ponsel, diperkecil di tablet) -->
                <div class="hidden md:flex items-end justify-center">
                    <x-ornamen.wayang :cermin="true"
                                      class="hero-wayang-img w-auto max-w-[22vw] lg:max-w-[280px] object-contain opacity-90 lg:opacity-100 drop-shadow-[0_8px_20px_rgba(212,168,74,0.12)]" />
                </div>
            </div>

            <!-- Badge Mitra Pemda -->
            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-surface-2 border border-line text-xs text-emas mb-3 sm:mb-4">
                <span class="w-2 h-2 rounded-full bg-emas animate-pulse"></span>
                <span class="font-medium tracking-wide">Mitra Resmi {{ config('daerah.dinas') }}</span>
            </div>

            <!-- Judul Utama (Terlihat Penuh Tanpa Scroll di 1366x768 & 1920x1080) -->
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-serif font-bold text-teks tracking-tight leading-tight max-w-3xl mx-auto mb-3 sm:mb-4">
                Karya Asli Pengrajin <span class="text-emas">{{ config('daerah.daerah') }}</span>
            </h1>

            <!-- Deskripsi Singkat -->
            <p class="text-xs sm:text-sm md:text-base text-teks-redup max-w-xl mx-auto leading-relaxed mb-6 sm:mb-7">
                Menghubungkan UMKM daerah terkurasi langsung ke tangan Anda dengan jaminan keaslian mutu dan subsidi ongkir dari pemerintah daerah.
            </p>

            <!-- Aksi Utama: Jelajahi Produk & Outline Jadi Mitra UMKM -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
                <a href="#katalog" class="w-full sm:w-auto px-6 sm:px-7 py-3 rounded-lg bg-emas hover:bg-emas-redup text-[#0F0D0C] font-semibold text-sm tracking-wide transition-colors focus:outline-none focus:ring-2 focus:ring-emas focus:ring-offset-2 focus:ring-offset-bg text-center shadow-lg">
                    Jelajahi Produk Daerah
                </a>
                <a href="{{ route('mitra') }}" class="w-full sm:w-auto px-6 sm:px-7 py-3 rounded-lg bg-transparent hover:bg-surface-2 text-emas border border-emas/60 hover:border-emas font-medium text-sm tracking-wide transition-colors text-center focus:outline-none focus:ring-2 focus:ring-emas">
                    Jadi Mitra UMKM
                </a>
            </div>

            <!-- Pembatas Ornamen -->
            <x-ornamen.pembatas class="max-w-xs my-8 sm:my-10" />

            <!-- Poin Keunggulan B2G2C -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6 text-left mt-6">
                <!-- Poin 1: Kurasi Dinas -->
                <div class="relative bg-surface p-5 sm:p-6 rounded-xl border border-line group hover:border-line/80 transition-colors">
                    <div class="absolute top-2 right-2">
                        <x-ornamen.sudut position="top-right" class="w-4 h-4 text-emas" />
                    </div>
                    <div class="w-9 h-9 rounded-lg bg-surface-2 border border-line flex items-center justify-center mb-3 text-emas">
                        <x-ornamen.gunungan class="w-5 h-5 text-emas" />
                    </div>
                    <h3 class="text-base sm:text-lg font-serif font-bold text-teks mb-1.5">Terkurasi Dinas</h3>
                    <p class="text-xs text-teks-redup leading-relaxed">
                        Setiap produk telah lolos uji standar mutu dan legalitas oleh {{ config('daerah.dinas') }}.
                    </p>
                </div>

                <!-- Poin 2: Subsidi Ongkir -->
                <div class="relative bg-surface p-5 sm:p-6 rounded-xl border border-line group hover:border-line/80 transition-colors">
                    <div class="absolute top-2 right-2">
                        <x-ornamen.sudut position="top-right" class="w-4 h-4 text-emas" />
                    </div>
                    <div class="w-9 h-9 rounded-lg bg-surface-2 border border-line flex items-center justify-center mb-3 text-emas">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-base sm:text-lg font-serif font-bold text-teks mb-1.5">Subsidi Ongkir {{ config('daerah.subsidi_persen') }}%</h3>
                    <p class="text-xs text-teks-redup leading-relaxed">
                        Potongan ongkos kirim resmi ke seluruh zona Nusantara didukung oleh {{ config('daerah.sponsor') }}.
                    </p>
                </div>

                <!-- Poin 3: Cerita Budaya -->
                <div class="relative bg-surface p-5 sm:p-6 rounded-xl border border-line group hover:border-line/80 transition-colors">
                    <div class="absolute top-2 right-2">
                        <x-ornamen.sudut position="top-right" class="w-4 h-4 text-emas" />
                    </div>
                    <div class="w-9 h-9 rounded-lg bg-surface-2 border border-line flex items-center justify-center mb-3 text-emas">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="text-base sm:text-lg font-serif font-bold text-teks mb-1.5">Cerita di Balik Karya</h3>
                    <p class="text-xs text-teks-redup leading-relaxed">
                        Mengenal nilai filosofis, sejarah pengrajin lokal, dan tradisi luhur di setiap buah tangan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Zona Subsidi Ongkir (Membaca config/daerah.php dan format rupiah) -->
    <section class="py-12 sm:py-14 bg-surface-2 border-b border-line">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <span class="text-xs uppercase tracking-widest text-emas font-semibold block mb-1">
                    Dukungan Biaya Kirim
                </span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-teks">
                    Tarif Pengiriman & Subsidi Resmi
                </h2>
                <p class="text-xs sm:text-sm text-teks-redup mt-2">
                    Dikelola bersama {{ config('daerah.sponsor') }} dengan potongan subsidi langsung sebesar {{ config('daerah.subsidi_persen') }}%
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach(config('daerah.zona') as $namaZona => $tarifAsli)
                    @php
                        $subsidi = $tarifAsli * (config('daerah.subsidi_persen') / 100);
                        $tarifBayar = $tarifAsli - $subsidi;
                    @endphp
                    <div class="bg-surface p-5 rounded-lg border border-line">
                        <span class="block text-xs text-teks-redup mb-1">{{ $namaZona }}</span>
                        <div class="flex items-baseline space-x-2">
                            <span class="text-lg font-bold text-emas">@rupiah($tarifBayar)</span>
                            <span class="text-xs text-teks-redup line-through">@rupiah($tarifAsli)</span>
                        </div>
                        <span class="inline-block mt-2 text-[11px] text-emerald-400 bg-emerald-950/60 px-2 py-0.5 rounded border border-emerald-800/40">
                            Hemat @rupiah($subsidi) ({{ config('daerah.subsidi_persen') }}%)
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
