<x-layouts.app :title="$umkm->nama_usaha">
    <!-- Header Profil UMKM -->
    <section class="relative bg-surface py-12 sm:py-16 border-b border-line overflow-hidden">
        <x-ornamen.kawung-bg opacity="opacity-5" />

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
            <!-- Breadcrumbs -->
            <nav class="flex items-center space-x-2 text-xs text-teks-redup mb-6">
                <a href="{{ route('home') }}" class="hover:text-emas transition-colors">Beranda</a>
                <span>/</span>
                <a href="{{ route('mitra') }}" class="hover:text-emas transition-colors">Mitra UMKM</a>
                <span>/</span>
                <span class="text-teks font-medium">{{ $umkm->nama_usaha }}</span>
            </nav>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
                <!-- Avatar / Inisial Logo Profil -->
                <div class="md:col-span-3 lg:col-span-2">
                    <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl bg-surface-2 border-2 border-emas/40 overflow-hidden flex items-center justify-center text-emas font-serif font-bold text-3xl shadow-xl">
                        @if ($umkm->logo_url)
                            <img src="{{ $umkm->logo_url }}" alt="{{ $umkm->nama_usaha }}" class="w-full h-full object-cover">
                        @else
                            {{ substr($umkm->nama_usaha, 0, 1) }}
                        @endif
                    </div>
                </div>

                <!-- Informasi Detail UMKM -->
                <div class="md:col-span-9 lg:col-span-10">
                    <div class="flex flex-wrap items-center gap-2 sm:gap-3 mb-2">
                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-surface-2 text-emas border border-emas/40 flex items-center space-x-1.5 shadow-sm">
                            <span class="w-2 h-2 rounded-full bg-emas animate-pulse"></span>
                            <span>Mitra Resmi Terkurasi</span>
                        </span>
                        <span class="text-xs text-teks-redup">
                            Binaan {{ config('daerah.dinas') }}
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-serif font-bold text-teks tracking-tight leading-tight mb-2">
                        {{ $umkm->nama_usaha }}
                    </h1>

                    <p class="text-xs sm:text-sm text-emas flex items-center mb-4">
                        <svg class="w-4 h-4 mr-1 text-emas shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 116 0z" />
                        </svg>
                        <span>Wilayah: <strong>{{ $umkm->wilayah }}</strong> &bull; {{ $umkm->alamat }}</span>
                    </p>

                    <p class="text-xs sm:text-sm text-teks-redup max-w-3xl leading-relaxed">
                        {{ $umkm->deskripsi }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Katalog Produk Milik UMKM Ini -->
    <section class="py-12 sm:py-16 bg-[#0F0D0C]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8 pb-4 border-b border-line">
                <div>
                    <span class="text-xs uppercase tracking-widest text-emas font-semibold block mb-1">
                        Karya Otentik
                    </span>
                    <h2 class="text-xl sm:text-2xl font-serif font-bold text-teks">
                        Daftar Produk Terkurasi dari {{ $umkm->nama_usaha }}
                    </h2>
                </div>
                <span class="text-xs text-teks-redup bg-surface-2 px-3 py-1.5 rounded-lg border border-line">
                    {{ $umkm->products->count() }} Produk Tersedia
                </span>
            </div>

            @if($umkm->products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($umkm->products as $product)
                        <x-produk.card :product="$product" />
                    @endforeach
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-16 bg-surface rounded-2xl border border-line max-w-md mx-auto">
                    <x-ornamen.gunungan class="w-10 h-10 text-emas/40 mx-auto mb-3" />
                    <p class="text-sm text-teks-redup">Belum ada produk aktif yang terdaftar untuk UMKM ini.</p>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
