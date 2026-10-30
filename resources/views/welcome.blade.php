<x-layouts.app title="Beranda">
    <!-- Hero Section -->
    <section class="relative py-20 lg:py-28 overflow-hidden border-b border-line">
        <!-- Pola Kawung Halus -->
        <x-ornamen.kawung-bg opacity="opacity-6" />

        <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center z-10">
            <!-- Gapura & Badge Mitra Pemda -->
            <div class="flex flex-col items-center justify-center mb-6">
                <x-ornamen.gapura class="w-28 sm:w-36 h-auto text-emas mb-4" />
                <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-surface-2 border border-line text-xs text-emas">
                    <span class="w-2 h-2 rounded-full bg-emas animate-pulse"></span>
                    <span class="font-medium tracking-wide">Mitra Resmi {{ config('daerah.dinas') }}</span>
                </div>
            </div>

            <!-- Judul Utama & Cerita Budaya -->
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-serif font-bold text-teks tracking-tight leading-tight max-w-3xl mx-auto mb-6">
                Karya Asli Pengrajin <span class="text-emas">{{ config('daerah.daerah') }}</span>
            </h1>

            <p class="text-base sm:text-lg text-teks-redup max-w-2xl mx-auto leading-relaxed mb-8">
                Menghubungkan UMKM daerah terkurasi langsung ke tangan Anda dengan jaminan keaslian mutu dan subsidi ongkir dari pemerintah daerah.
            </p>

            <!-- Aksi Utama & Panggilan Bertindak -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="#katalog" class="w-full sm:w-auto px-7 py-3.5 rounded-lg bg-emas hover:bg-emas-redup text-[#0F0D0C] font-semibold text-sm tracking-wide transition-colors focus:outline-none focus:ring-2 focus:ring-emas focus:ring-offset-2 focus:ring-offset-bg text-center">
                    Jelajahi Produk Daerah
                </a>
                @guest
                    <a href="{{ route('register') }}" class="w-full sm:w-auto px-7 py-3.5 rounded-lg bg-surface-2 hover:bg-line text-teks font-medium text-sm border border-line transition-colors text-center">
                        Daftar Sebagai Pembeli
                    </a>
                @else
                    <span class="text-xs text-teks-redup bg-surface-2 px-4 py-3 rounded-lg border border-line">
                        Masuk sebagai: <strong class="text-emas">{{ Auth::user()->name }}</strong> ({{ Auth::user()->role_label }})
                    </span>
                @endguest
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

    <!-- Section Verifikasi Tahap 1 (Status Role & Uji Middleware) -->
    <section class="py-12 bg-surface">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="border border-line rounded-xl p-6 bg-[#0F0D0C]/80">
                <div class="flex items-center space-x-3 mb-4">
                    <x-ornamen.gunungan class="w-6 h-6 text-emas" />
                    <h3 class="text-xl font-serif font-bold text-emas">
                        Status Fondasi Tahap 1
                    </h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs text-teks-redup">
                    <div>
                        <span class="text-teks block font-semibold mb-1">Status Sesi Saat Ini:</span>
                        @auth
                            <p class="text-emerald-400">
                                Sudah masuk sebagai: <strong class="text-teks">{{ Auth::user()->name }}</strong>
                            </p>
                            <p class="mt-0.5">Role aktif: <span class="text-emas font-semibold">{{ Auth::user()->role_label }}</span> (<code>{{ Auth::user()->role }}</code>)</p>
                            <p class="mt-0.5">Email: {{ Auth::user()->email }}</p>
                        @else
                            <p class="text-amber-400">
                                Tamu (Guest) — Belum masuk.
                            </p>
                            <p class="mt-1">
                                Silakan <a href="{{ route('login') }}" class="text-emas underline">Masuk</a> atau <a href="{{ route('register') }}" class="text-emas underline">Daftar</a>.
                            </p>
                        @endauth
                    </div>

                    <div>
                        <span class="text-teks block font-semibold mb-1">Uji Coba Rute Proteksi Role:</span>
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('penjual.dashboard') }}" class="text-emas hover:underline">
                                    /penjual/dasbor
                                </a>
                                <span class="text-teks-redup/80">(hanya role penjual)</span>
                            </li>
                            <li>
                                <a href="{{ route('admin.dashboard') }}" class="text-emas hover:underline">
                                    /admin/dasbor
                                </a>
                                <span class="text-teks-redup/80">(hanya role admin)</span>
                            </li>
                            <li>
                                <a href="{{ route('super.dashboard') }}" class="text-emas hover:underline">
                                    /super/dasbor
                                </a>
                                <span class="text-teks-redup/80">(hanya role super_admin)</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
