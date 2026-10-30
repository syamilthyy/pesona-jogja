<x-layouts.app title="Beranda">
    <!-- Hero Section -->
    <section class="relative py-16 sm:py-20 lg:py-24 overflow-hidden border-b border-line">
        <!-- Pola Kawung Halus -->
        <x-ornamen.kawung-bg opacity="opacity-6" />

        <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center z-10">
            <!-- Komposisi Visual Hero: Wayang Kiri - Tugu Tengah - Wayang Kanan (Cermin) -->
            <div class="flex items-end justify-center gap-2 sm:gap-6 md:gap-10 mb-6 sm:mb-8 select-none">
                <!-- Wayang Kiri (Sembunyi di Ponsel) -->
                <div class="hidden md:flex flex-col items-center justify-end pb-2">
                    <x-ornamen.wayang class="w-24 lg:w-32 h-auto opacity-80" />
                </div>

                <!-- Tugu Yogyakarta (Tengah, Paling Besar) -->
                <div class="flex flex-col items-center justify-center">
                    <x-ornamen.tugu class="w-36 sm:w-48 lg:w-56 h-auto" />
                </div>

                <!-- Wayang Kanan (Cermin CSS scale-x-[-1], Sembunyi di Ponsel) -->
                <div class="hidden md:flex flex-col items-center justify-end pb-2">
                    <x-ornamen.wayang :cermin="true" class="w-24 lg:w-32 h-auto opacity-80" />
                </div>
            </div>

            <!-- Badge Mitra Pemda -->
            <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-surface-2 border border-line text-xs text-emas mb-5">
                <span class="w-2 h-2 rounded-full bg-emas animate-pulse"></span>
                <span class="font-medium tracking-wide">Mitra Resmi {{ config('daerah.dinas') }}</span>
            </div>

            <!-- Judul Utama -->
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-serif font-bold text-teks tracking-tight leading-tight max-w-3xl mx-auto mb-4 sm:mb-6">
                Karya Asli Pengrajin <span class="text-emas">{{ config('daerah.daerah') }}</span>
            </h1>

            <!-- Deskripsi Singkat -->
            <p class="text-sm sm:text-base lg:text-lg text-teks-redup max-w-2xl mx-auto leading-relaxed mb-8">
                Menghubungkan UMKM daerah terkurasi langsung ke tangan Anda dengan jaminan keaslian mutu dan subsidi ongkir dari pemerintah daerah.
            </p>

            <!-- Aksi Utama: Jelajahi Produk & Outline Jadi Mitra UMKM -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
                <a href="#katalog" class="w-full sm:w-auto px-7 py-3.5 rounded-lg bg-emas hover:bg-emas-redup text-[#0F0D0C] font-semibold text-sm tracking-wide transition-colors focus:outline-none focus:ring-2 focus:ring-emas focus:ring-offset-2 focus:ring-offset-bg text-center shadow-lg">
                    Jelajahi Produk Daerah
                </a>
                <a href="{{ route('mitra') }}" class="w-full sm:w-auto px-7 py-3.5 rounded-lg bg-transparent hover:bg-surface-2 text-emas border border-emas/60 hover:border-emas font-medium text-sm tracking-wide transition-colors text-center focus:outline-none focus:ring-2 focus:ring-emas">
                    Jadi Mitra UMKM
                </a>
            </div>

            <!-- Pembatas Ornamen -->
            <x-ornamen.pembatas class="max-w-xs my-10" />

            <!-- Poin Keunggulan B2G2C -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left mt-8">
                <!-- Poin 1: Kurasi Dinas -->
                <div class="relative bg-surface p-6 rounded-xl border border-line group hover:border-line/80 transition-colors">
                    <div class="absolute top-2 right-2">
                        <x-ornamen.sudut position="top-right" class="w-4 h-4 text-emas" />
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-surface-2 border border-line flex items-center justify-center mb-4 text-emas">
                        <x-ornamen.gunungan class="w-5 h-5 text-emas" />
                    </div>
                    <h3 class="text-lg font-serif font-bold text-teks mb-2">Terkurasi Dinas</h3>
                    <p class="text-xs text-teks-redup leading-relaxed">
                        Setiap produk telah lolos uji standar mutu dan legalitas oleh {{ config('daerah.dinas') }}.
                    </p>
                </div>

                <!-- Poin 2: Subsidi Ongkir -->
                <div class="relative bg-surface p-6 rounded-xl border border-line group hover:border-line/80 transition-colors">
                    <div class="absolute top-2 right-2">
                        <x-ornamen.sudut position="top-right" class="w-4 h-4 text-emas" />
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-surface-2 border border-line flex items-center justify-center mb-4 text-emas">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-serif font-bold text-teks mb-2">Subsidi Ongkir {{ config('daerah.subsidi_persen') }}%</h3>
                    <p class="text-xs text-teks-redup leading-relaxed">
                        Potongan ongkos kirim resmi ke seluruh zona Nusantara didukung oleh {{ config('daerah.sponsor') }}.
                    </p>
                </div>

                <!-- Poin 3: Cerita Budaya -->
                <div class="relative bg-surface p-6 rounded-xl border border-line group hover:border-line/80 transition-colors">
                    <div class="absolute top-2 right-2">
                        <x-ornamen.sudut position="top-right" class="w-4 h-4 text-emas" />
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-surface-2 border border-line flex items-center justify-center mb-4 text-emas">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-serif font-bold text-teks mb-2">Cerita di Balik Karya</h3>
                    <p class="text-xs text-teks-redup leading-relaxed">
                        Mengenal nilai filosofis, sejarah pengrajin lokal, dan tradisi luhur di setiap buah tangan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Zona Subsidi Ongkir (Membaca config/daerah.php dan format rupiah) -->
    <section class="py-14 bg-surface-2 border-b border-line">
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
