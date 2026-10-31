@props([
    'product',
])

<article class="group relative bg-surface border border-line rounded-xl overflow-hidden hover:border-emas/50 transition-all duration-300 flex flex-col h-full focus-within:ring-2 focus-within:ring-emas">
    <!-- Sudut Ornamen di 4 Sudut Kartu -->
    <div class="absolute top-1.5 left-1.5 z-20 opacity-30 group-hover:opacity-90 transition-opacity pointer-events-none">
        <x-ornamen.sudut position="top-left" size="w-3.5 h-3.5" />
    </div>
    <div class="absolute top-1.5 right-1.5 z-20 opacity-30 group-hover:opacity-90 transition-opacity pointer-events-none">
        <x-ornamen.sudut position="top-right" size="w-3.5 h-3.5" />
    </div>
    <div class="absolute bottom-1.5 left-1.5 z-20 opacity-30 group-hover:opacity-90 transition-opacity pointer-events-none">
        <x-ornamen.sudut position="bottom-left" size="w-3.5 h-3.5" />
    </div>
    <div class="absolute bottom-1.5 right-1.5 z-20 opacity-30 group-hover:opacity-90 transition-opacity pointer-events-none">
        <x-ornamen.sudut position="bottom-right" size="w-3.5 h-3.5" />
    </div>

    <!-- Area Foto / Placeholder Konsisten Rasio 4:5 -->
    <div class="aspect-[4/5] relative w-full bg-surface-2 overflow-hidden flex items-center justify-center border-b border-line/60">
        @if($product->foto_url)
            <img src="{{ $product->foto_url }}"
                 alt="{{ $product->nama }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                 loading="lazy" />
        @else
            <!-- Placeholder Gelap Berornamen Jawa (SPEC.md Bagian 7) -->
            <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center bg-gradient-to-b from-surface-2 via-[#161210] to-[#0F0D0C] relative select-none">
                <x-ornamen.kawung-bg opacity="opacity-5" />
                <div class="w-12 h-12 rounded-full bg-surface border border-line flex items-center justify-center text-emas/60 mb-2 group-hover:border-emas/50 group-hover:text-emas transition-colors shadow-inner">
                    <x-ornamen.gunungan class="w-6 h-6 object-contain" />
                </div>
                <span class="text-xs font-serif text-emas/80 tracking-wider font-semibold">
                    {{ $product->category->nama ?? 'Produk Budaya' }}
                </span>
                <span class="text-[11px] text-teks-redup/70 mt-1 max-w-[160px] leading-tight">
                    Placeholder Ornamen Khas Daerah
                </span>
            </div>
        @endif

        <!-- Badge Kategori & Kurasi Pemda di Atas Foto -->
        <div class="absolute top-3 left-3 right-3 flex items-center justify-between z-10 pointer-events-none">
            <span class="px-2.5 py-1 rounded-md text-[10px] font-medium bg-surface/90 backdrop-blur-sm text-teks-redup border border-line shadow">
                {{ $product->category->nama ?? 'Kategori' }}
            </span>
            <span class="px-2.5 py-1 rounded-md text-[10px] font-medium bg-surface/90 backdrop-blur-sm text-emas border border-emas/40 flex items-center space-x-1.5 shadow">
                <span class="w-1.5 h-1.5 rounded-full bg-emas animate-pulse"></span>
                <span>Terkurasi</span>
            </span>
        </div>
    </div>

    <!-- Area Informasi Produk -->
    <div class="p-4 sm:p-5 flex flex-col flex-grow justify-between">
        <div>
            <!-- Tautan Profil UMKM & Wilayah -->
            <div class="mb-1.5">
                <a href="{{ route('umkm.show', $product->umkmProfile->id) }}"
                   class="inline-flex items-center text-xs text-teks-redup hover:text-emas transition-colors z-20 relative">
                    <svg class="w-3.5 h-3.5 mr-1 text-emas/70 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <span class="truncate max-w-[200px]">{{ $product->umkmProfile->nama_usaha }}</span>
                    <span class="mx-1 text-line">&bull;</span>
                    <span class="text-[11px] text-teks-redup/70">{{ $product->umkmProfile->wilayah }}</span>
                </a>
            </div>

            <!-- Judul Produk -->
            <h3 class="font-serif font-bold text-base sm:text-lg text-teks group-hover:text-emas transition-colors line-clamp-2 leading-snug mb-2">
                <a href="{{ route('produk.show', $product->slug) }}">
                    <span class="absolute inset-0 z-10" aria-hidden="true"></span>
                    {{ $product->nama }}
                </a>
            </h3>

            <!-- Cuplikan Deskripsi -->
            <p class="text-xs text-teks-redup line-clamp-2 leading-relaxed mb-4">
                {{ $product->deskripsi }}
            </p>
        </div>

        <!-- Harga & Informasi Stok -->
        <div class="pt-3 border-t border-line/60 flex items-end justify-between mt-auto">
            <div>
                <span class="text-[10px] text-teks-redup block leading-none mb-1">Harga resmi</span>
                <span class="text-base sm:text-lg font-bold text-emas tracking-tight">
                    @rupiah($product->harga)
                </span>
            </div>
            <div class="text-right">
                <span class="text-[11px] text-teks-redup block mb-1">
                    Stok: <span class="text-teks font-medium">{{ $product->stok }}</span>
                </span>
                <span class="text-xs text-emas font-medium group-hover:underline inline-flex items-center">
                    Detail
                    <svg class="w-3.5 h-3.5 ml-0.5 transform group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </span>
            </div>
        </div>
    </div>
</article>
