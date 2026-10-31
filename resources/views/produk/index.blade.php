<x-layouts.app title="Katalog Produk">
    <!-- Header Halaman Katalog -->
    <section class="relative bg-surface py-10 sm:py-14 border-b border-line overflow-hidden">
        <x-ornamen.kawung-bg opacity="opacity-5" />

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
            <!-- Breadcrumbs -->
            <nav class="flex items-center space-x-2 text-xs text-teks-redup mb-4">
                <a href="{{ route('home') }}" class="hover:text-emas transition-colors">Beranda</a>
                <span>/</span>
                <span class="text-emas font-medium">Katalog Produk</span>
                @if($selectedCategory)
                    <span>/</span>
                    <span class="text-teks">{{ $selectedCategory->nama }}</span>
                @endif
            </nav>

            <div class="max-w-3xl">
                <div class="inline-flex items-center space-x-2 text-xs font-semibold text-emas uppercase tracking-widest mb-2">
                    <span class="w-2 h-2 rounded-full bg-emas"></span>
                    <span>Terkurasi {{ config('daerah.dinas') }}</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-serif font-bold text-teks tracking-tight leading-tight">
                    @if($selectedCategory)
                        Kategori {{ $selectedCategory->nama }}
                    @elseif($search)
                        Hasil Pencarian: "{{ $search }}"
                    @else
                        Katalog Produk Daerah {{ config('daerah.daerah') }}
                    @endif
                </h1>
                <p class="text-xs sm:text-sm text-teks-redup mt-2 leading-relaxed">
                    Jelajahi buah tangan autentik dari pengrajin lokal yang telah diverifikasi standar mutunya oleh pemerintah daerah dan didukung subsidi ongkos kirim.
                </p>
            </div>
        </div>
    </section>

    <!-- Konten Utama: Filter & Grid Produk -->
    <section class="py-10 sm:py-12 bg-[#0F0D0C] min-h-[500px]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Bar Pencarian & Filter Kategori -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                <!-- Filter Tabs Kategori -->
                <div class="flex items-center space-x-2 overflow-x-auto pb-2 md:pb-0 text-xs no-scrollbar">
                    <a href="{{ route('produk.index', array_filter(['q' => $search])) }}"
                       class="px-4 py-2 rounded-lg font-medium transition-colors whitespace-nowrap {{ !$selectedCategory ? 'bg-emas text-[#0F0D0C] font-semibold' : 'bg-surface-2 text-teks-redup hover:text-emas border border-line' }}">
                        Semua Kategori
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('produk.index', array_filter(['kategori' => $cat->slug, 'q' => $search])) }}"
                           class="px-4 py-2 rounded-lg font-medium transition-colors whitespace-nowrap {{ $selectedCategory && $selectedCategory->id === $cat->id ? 'bg-emas text-[#0F0D0C] font-semibold' : 'bg-surface-2 text-teks-redup hover:text-emas border border-line' }}">
                            {{ $cat->nama }} ({{ $cat->products_count }})
                        </a>
                    @endforeach
                </div>

                <!-- Form Pencarian -->
                <form method="GET" action="{{ route('produk.index') }}" class="w-full md:w-80 relative">
                    @if($selectedCategory)
                        <input type="hidden" name="kategori" value="{{ $selectedCategory->slug }}">
                    @endif
                    <input type="text"
                           name="q"
                           value="{{ $search }}"
                           placeholder="Cari nama produk / karya..."
                           class="w-full bg-surface-2 border border-line rounded-lg pl-3.5 pr-10 py-2 text-xs text-teks placeholder-teks-redup/60 focus:outline-none focus:ring-2 focus:ring-emas focus:border-emas transition-colors" />
                    <button type="submit"
                            aria-label="Cari Produk"
                            class="absolute right-1 top-1 bottom-1 px-2.5 text-teks-redup hover:text-emas transition-colors flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </form>
            </div>

            <!-- Keterangan Status Filter / Pencarian Aktif -->
            @if($search || $selectedCategory)
                <div class="flex items-center justify-between bg-surface-2 px-4 py-2.5 rounded-lg border border-line text-xs mb-6">
                    <div class="flex items-center space-x-2">
                        <span class="text-teks-redup">Menampilkan</span>
                        <span class="font-bold text-emas">{{ $products->total() }}</span>
                        <span class="text-teks-redup">produk</span>
                        @if($selectedCategory)
                            <span class="text-teks">dalam kategori <strong class="text-emas">{{ $selectedCategory->nama }}</strong></span>
                        @endif
                        @if($search)
                            <span class="text-teks">dengan kata kunci <strong class="text-emas">"{{ $search }}"</strong></span>
                        @endif
                    </div>
                    <a href="{{ route('produk.index') }}" class="text-rose-400 hover:text-rose-300 font-medium underline">
                        Hapus Filter
                    </a>
                </div>
            @endif

            <!-- Grid Produk -->
            @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($products as $product)
                        <x-produk.card :product="$product" />
                    @endforeach
                </div>

                <!-- Paginasi (8 produk per halaman) -->
                <div class="mt-12 flex justify-center">
                    {{ $products->links() }}
                </div>
            @else
                <!-- Empty State dengan Ornamen Gunungan (SPEC.md Bagian 6) -->
                <div class="text-center py-16 px-4 bg-surface rounded-2xl border border-line max-w-lg mx-auto">
                    <div class="w-16 h-16 rounded-full bg-surface-2 border border-line flex items-center justify-center mx-auto mb-4 text-emas/60">
                        <x-ornamen.gunungan class="w-8 h-8 object-contain" />
                    </div>
                    <h3 class="text-lg font-serif font-bold text-teks mb-2">
                        Produk Tidak Ditemukan
                    </h3>
                    <p class="text-xs text-teks-redup leading-relaxed mb-6">
                        Maaf, tidak ada produk terkurasi yang sesuai dengan pencarian atau filter yang Anda pilih. Coba gunakan kata kunci lain atau lihat seluruh katalog.
                    </p>
                    <a href="{{ route('produk.index') }}"
                       class="inline-block px-5 py-2.5 rounded-lg bg-emas hover:bg-emas-redup text-[#0F0D0C] font-semibold text-xs tracking-wide transition-colors shadow">
                        Tampilkan Semua Produk
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- Banner Informasi Subsidi Ongkir di Bawah Katalog -->
    <section class="py-8 bg-surface-2 border-t border-line text-center">
        <div class="max-w-4xl mx-auto px-4 text-xs text-teks-redup flex flex-col sm:flex-row items-center justify-center gap-3">
            <span class="inline-flex items-center px-2.5 py-1 rounded bg-surface border border-line text-emas font-semibold">
                Subsidi Ongkir {{ config('daerah.subsidi_persen') }}%
            </span>
            <span>Semua pesanan produk terkurasi di katalog ini berhak atas subsidi ongkos kirim resmi didukung {{ config('daerah.sponsor') }}.</span>
        </div>
    </section>
</x-layouts.app>
