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
                <a href="{{ route('produk.index') }}" class="w-full sm:w-auto px-6 sm:px-7 py-3 rounded-lg bg-emas hover:bg-emas-redup text-[#0F0D0C] font-semibold text-sm tracking-wide transition-colors focus:outline-none focus:ring-2 focus:ring-emas focus:ring-offset-2 focus:ring-offset-bg text-center shadow-lg">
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

    <!-- SECTION BARU: Produk Pilihan Terkurasi (Tahap 2) Ditaruh di Bawah Hero Sesuai Instruksi Mil -->
    <section class="py-14 sm:py-16 bg-surface border-b border-line relative overflow-hidden">
        <x-ornamen.kawung-bg opacity="opacity-4" />

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
            <!-- Header Section Produk Pilihan -->
            <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-8 sm:mb-10 gap-4">
                <div>
                    <div class="inline-flex items-center space-x-2 text-xs font-semibold text-emas uppercase tracking-widest mb-1">
                        <span>Kurasi Unggulan Daerah</span>
                        <span class="text-line">&bull;</span>
                        <span class="text-teks-redup normal-case tracking-normal">Standar Mutu {{ config('daerah.dinas') }}</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-serif font-bold text-teks">
                        Produk Pilihan Pengrajin {{ config('daerah.daerah') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-teks-redup mt-2 max-w-2xl leading-relaxed">
                        Karya kriya otentik, batik bermutu tinggi, dan kuliner khas yang telah lolos standardisasi resmi dinas daerah.
                    </p>
                </div>

                <!-- Tautan ke Katalog Penuh -->
                <div class="shrink-0">
                    <a href="{{ route('produk.index') }}"
                       class="inline-flex items-center text-xs sm:text-sm font-medium text-emas hover:text-teks transition-colors group">
                        <span>Lihat Seluruh Katalog</span>
                        <svg class="w-4 h-4 ml-1.5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Tab Kategori Cepat -->
            @if(isset($categories) && $categories->count() > 0)
                <div class="flex items-center space-x-2 sm:space-x-3 overflow-x-auto pb-4 mb-6 text-xs no-scrollbar">
                    <a href="{{ route('produk.index') }}"
                       class="px-3.5 py-1.5 rounded-full bg-surface-2 hover:bg-line text-teks border border-line hover:border-emas/50 whitespace-nowrap transition-colors">
                        Semua Kategori
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('produk.index', ['kategori' => $cat->slug]) }}"
                           class="px-3.5 py-1.5 rounded-full bg-surface-2 hover:bg-line text-teks-redup hover:text-emas border border-line hover:border-emas/50 whitespace-nowrap transition-colors">
                            {{ $cat->nama }} ({{ $cat->products_count }})
                        </a>
                    @endforeach
                </div>
            @endif

            <!-- Grid Produk Pilihan (Eager Loaded) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($produkPilihan as $produk)
                    <x-produk.card :product="$produk" />
                @empty
                    <div class="col-span-full text-center py-12 bg-surface-2 rounded-xl border border-line">
                        <x-ornamen.gunungan class="w-10 h-10 text-emas/50 mx-auto mb-3" />
                        <p class="text-sm text-teks-redup">Belum ada produk terkurasi yang ditampilkan.</p>
                    </div>
                @endforelse
            </div>

            <!-- Slot Banner Sponsor BUMD (SPEC.md Bagian 0, 7 & 9) -->
            <div class="mt-12 sm:mt-14 relative bg-surface-2 rounded-2xl border border-emas/30 p-6 sm:p-8 overflow-hidden">
                <div class="absolute top-2 right-2">
                    <x-ornamen.sudut position="top-right" size="w-5 h-5" />
                </div>
                <div class="flex flex-col md:flex-row items-center justify-between gap-6 relative z-10">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 rounded-xl bg-surface border border-line flex items-center justify-center shrink-0 text-emas">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <div>
                            <span class="text-[11px] font-semibold tracking-wider text-emas uppercase block">
                                Mitra Pembiayaan & Sponsor Resmi BUMD
                            </span>
                            <h3 class="text-lg sm:text-xl font-serif font-bold text-teks">
                                {{ config('daerah.sponsor', 'Bank Pembangunan Daerah DIY') }}
                            </h3>
                            <p class="text-xs text-teks-redup mt-1 max-w-xl leading-relaxed">
                                Mendukung subsidi ongkos kirim resmi sebesar {{ config('daerah.subsidi_persen') }}% untuk memperluas jangkauan pasar produk lokal {{ config('daerah.daerah') }} ke seluruh penjuru Nusantara.
                            </p>
                        </div>
                    </div>
                    <div class="shrink-0">
                        <a href="{{ route('produk.index') }}"
                           class="px-5 py-2.5 rounded-lg bg-emas hover:bg-emas-redup text-[#0F0D0C] font-semibold text-xs tracking-wide transition-colors inline-block text-center shadow">
                            Manfaatkan Subsidi Ongkir
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Zona Subsidi Ongkir (Membaca config/daerah.php dan format rupiah) - Tetap Dipertahankan -->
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
