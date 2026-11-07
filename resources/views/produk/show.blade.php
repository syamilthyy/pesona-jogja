<x-layouts.app :title="$product->nama">
    <div class="bg-[#0F0D0C] py-8 sm:py-12 border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumbs -->
            <nav class="flex items-center space-x-2 text-xs text-teks-redup mb-6 overflow-x-auto no-scrollbar">
                <a href="{{ route('home') }}" class="hover:text-emas transition-colors whitespace-nowrap">Beranda</a>
                <span>/</span>
                <a href="{{ route('produk.index') }}" class="hover:text-emas transition-colors whitespace-nowrap">Katalog Produk</a>
                <span>/</span>
                <a href="{{ route('produk.index', ['kategori' => $product->category->slug]) }}" class="hover:text-emas transition-colors whitespace-nowrap">
                    {{ $product->category->nama }}
                </a>
                <span>/</span>
                <span class="text-teks truncate max-w-[200px]">{{ $product->nama }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
                <!-- Kolom Kiri: Foto / Placeholder Berornamen (5 kolom desktop) -->
                <div class="lg:col-span-5">
                    <div class="relative bg-surface rounded-2xl border border-line p-2 overflow-hidden shadow-xl">
                        <!-- Ornamen Sudut -->
                        <div class="absolute top-4 left-4 z-20 pointer-events-none opacity-60">
                            <x-ornamen.sudut position="top-left" size="w-5 h-5" />
                        </div>
                        <div class="absolute top-4 right-4 z-20 pointer-events-none opacity-60">
                            <x-ornamen.sudut position="top-right" size="w-5 h-5" />
                        </div>
                        <div class="absolute bottom-4 left-4 z-20 pointer-events-none opacity-60">
                            <x-ornamen.sudut position="bottom-left" size="w-5 h-5" />
                        </div>
                        <div class="absolute bottom-4 right-4 z-20 pointer-events-none opacity-60">
                            <x-ornamen.sudut position="bottom-right" size="w-5 h-5" />
                        </div>

                        <!-- Gambar / Placeholder Rasio 4:5 -->
                        <div class="aspect-[4/5] relative w-full bg-surface-2 rounded-xl overflow-hidden flex items-center justify-center">
                            @if($product->foto_url)
                                <img src="{{ $product->foto_url }}"
                                     alt="{{ $product->nama }}"
                                     class="w-full h-full object-cover" />
                            @else
                                <!-- Placeholder Gelap Berornamen Jawa -->
                                <div class="w-full h-full flex flex-col items-center justify-center p-8 text-center bg-gradient-to-b from-surface-2 via-[#161210] to-[#0F0D0C] relative select-none">
                                    <x-ornamen.kawung-bg opacity="opacity-6" />
                                    <div class="w-16 h-16 rounded-2xl bg-surface border border-line flex items-center justify-center text-emas mb-3 shadow-inner">
                                        <x-ornamen.gunungan class="w-8 h-8 object-contain" />
                                    </div>
                                    <span class="text-sm font-serif font-bold text-emas tracking-wider">
                                        {{ $product->category->nama }}
                                    </span>
                                    <span class="text-xs text-teks-redup mt-1.5 max-w-[200px] leading-relaxed">
                                        Placeholder Ornamen Jawa Terkurasi {{ config('daerah.dinas') }}
                                    </span>
                                    <div class="mt-4 inline-flex items-center space-x-1.5 px-3 py-1 rounded-full bg-surface/80 border border-line text-[10px] text-teks-redup">
                                        <span>Data Contoh Foto Asli Segera Hadir</span>
                                    </div>
                                </div>
                            @endif

                            <!-- Badge Kurasi Dinas di Sudut Atas Foto -->
                            <div class="absolute top-4 right-4 z-10">
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-surface/90 backdrop-blur-sm text-emas border border-emas/40 flex items-center space-x-1.5 shadow">
                                    <span class="w-2 h-2 rounded-full bg-emas animate-pulse"></span>
                                    <span>Mitra Resmi {{ config('daerah.dinas') }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Ringkasan Jaminan Pemda -->
                    <div class="mt-4 p-4 rounded-xl bg-surface-2 border border-line flex items-center space-x-3 text-xs text-teks-redup">
                        <div class="w-8 h-8 rounded-lg bg-surface border border-line flex items-center justify-center text-emas shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div>
                            <span class="text-teks font-medium block">Jaminan Keaslian Mutu Daerah</span>
                            <span>Produk dikurasi langsung dari pengrajin terdaftar {{ config('daerah.dinas') }}.</span>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Informasi Produk, Cerita Budaya & Aksi (7 kolom desktop) -->
                <div class="lg:col-span-7 flex flex-col justify-between">
                    <div>
                        <!-- Info Label Kategori & Wilayah UMKM -->
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <a href="{{ route('produk.index', ['kategori' => $product->category->slug]) }}"
                               class="px-2.5 py-1 rounded-md text-xs font-medium bg-surface-2 text-emas border border-line hover:border-emas/50 transition-colors">
                                {{ $product->category->nama }}
                            </a>
                            <span class="text-line">&bull;</span>
                            <a href="{{ route('umkm.show', $product->umkmProfile->id) }}"
                               class="text-xs text-teks-redup hover:text-emas transition-colors flex items-center">
                                <span>{{ $product->umkmProfile->nama_usaha }}</span>
                                <span class="mx-1 text-line">&bull;</span>
                                <span>{{ $product->umkmProfile->wilayah }}</span>
                            </a>
                        </div>

                        <!-- Judul Produk -->
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-serif font-bold text-teks tracking-tight leading-tight mb-4">
                            {{ $product->nama }}
                        </h1>

                        <!-- Harga & Subsidi Ongkir -->
                        <div class="bg-surface p-4 sm:p-5 rounded-xl border border-line mb-6">
                            <span class="text-xs text-teks-redup block mb-1">Harga Resmi Terkurasi</span>
                            <div class="flex flex-wrap items-baseline gap-3">
                                <span class="text-2xl sm:text-3xl font-serif font-bold text-emas">
                                    @rupiah($product->harga)
                                </span>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-950/70 text-emerald-300 border border-emerald-800/50">
                                    Didukung Subsidi Ongkir {{ config('daerah.subsidi_persen') }}%
                                </span>
                            </div>
                            <p class="text-[11px] text-teks-redup/80 mt-2">
                                Potongan ongkos kirim resmi ke seluruh zona tujuan dibiayai oleh {{ config('daerah.sponsor') }}.
                            </p>
                        </div>

                        <!-- Spesifikasi Ringkas -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-6 text-xs">
                            <div class="p-3 rounded-lg bg-surface-2 border border-line">
                                <span class="text-teks-redup block mb-0.5">Ketersediaan Stok</span>
                                <span class="text-teks font-bold">{{ $product->stok }} buah</span>
                            </div>
                            <div class="p-3 rounded-lg bg-surface-2 border border-line">
                                <span class="text-teks-redup block mb-0.5">Berat Kirim</span>
                                <span class="text-teks font-bold">{{ $product->berat_gram }} gram</span>
                            </div>
                            <div class="p-3 rounded-lg bg-surface-2 border border-line col-span-2 sm:col-span-1">
                                <span class="text-teks-redup block mb-0.5">Asal Daerah</span>
                                <span class="text-teks font-bold truncate block">{{ $product->umkmProfile->wilayah }}</span>
                            </div>
                        </div>

                        <!-- Deskripsi Produk -->
                        <div class="mb-6">
                            <h2 class="text-sm font-semibold uppercase tracking-wider text-teks mb-2">
                                Deskripsi Produk
                            </h2>
                            <p class="text-xs sm:text-sm text-teks-redup leading-relaxed">
                                {{ $product->deskripsi }}
                            </p>
                        </div>

                        <!-- Blok Cerita Budaya (SPEC.md Bagian 7 & Ide Bisnis C6) -->
                        <div class="relative bg-surface-2 p-5 sm:p-6 rounded-xl border border-emas/40 mb-6 overflow-hidden">
                            <div class="absolute top-2 right-2 opacity-50">
                                <x-ornamen.sudut position="top-right" size="w-4 h-4" />
                            </div>
                            <div class="flex items-center space-x-2 text-xs font-semibold text-emas uppercase tracking-widest mb-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                                <span>Cerita di Balik Karya</span>
                            </div>
                            <p class="text-xs sm:text-sm text-teks leading-relaxed italic">
                                "{{ $product->cerita }}"
                            </p>
                            <span class="block text-[11px] text-teks-redup/70 mt-2">
                                Catatan: Nilai filosofis dan teknik kerajinan disuplai oleh {{ $product->umkmProfile->nama_usaha }}.
                            </span>
                        </div>

                        <!-- Kartu Profil Singkat UMKM Penjual -->
                        <div class="p-4 rounded-xl bg-surface border border-line flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-lg bg-surface-2 border border-line flex items-center justify-center text-emas shrink-0 font-serif font-bold text-sm">
                                    {{ substr($product->umkmProfile->nama_usaha, 0, 1) }}
                                </div>
                                <div>
                                    <span class="text-[11px] text-teks-redup block">Dibuat oleh Mitra UMKM:</span>
                                    <h3 class="text-sm font-bold text-teks">{{ $product->umkmProfile->nama_usaha }}</h3>
                                    <span class="text-xs text-teks-redup/70">{{ $product->umkmProfile->wilayah }}</span>
                                </div>
                            </div>
                            <a href="{{ route('umkm.show', $product->umkmProfile->id) }}"
                               class="px-3.5 py-1.5 rounded-lg bg-surface-2 hover:bg-line text-xs text-emas font-medium border border-line transition-colors self-start sm:self-auto">
                                Profil UMKM &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- Tombol Aksi & Bantuan Sesuai Instruksi Mil -->
                    <div class="pt-4 border-t border-line/60">
                        <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
                            @if($product->stok > 0)
                                <form action="{{ route('keranjang.store') }}" method="POST" class="w-full sm:flex-1 flex items-center gap-3">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    
                                    <!-- Pengatur Jumlah Produk Kustom (Minimalis Rounded Sesuai Referensi) -->
                                    <div class="inline-flex items-center rounded-xl bg-surface-2 border border-line overflow-hidden shrink-0 h-11 sm:h-12 select-none shadow-inner"
                                         role="group"
                                         aria-label="Pilih jumlah produk">
                                        <button type="button"
                                                id="btn-minus"
                                                aria-label="Kurangi jumlah"
                                                class="w-10 sm:w-11 h-full flex items-center justify-center text-teks-redup hover:text-emas hover:bg-surface/80 active:bg-surface transition-colors cursor-pointer disabled:opacity-30 disabled:cursor-not-allowed focus:outline-none">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4" />
                                            </svg>
                                        </button>

                                        <input type="number"
                                               id="qty"
                                               name="qty"
                                               value="1"
                                               min="1"
                                               max="{{ $product->stok }}"
                                               readonly
                                               class="w-11 sm:w-12 h-full bg-surface border-x border-line text-center text-sm font-bold text-teks focus:outline-none select-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none cursor-default"
                                               aria-live="polite">

                                        <button type="button"
                                                id="btn-plus"
                                                aria-label="Tambah jumlah"
                                                class="w-10 sm:w-11 h-full flex items-center justify-center text-teks-redup hover:text-emas hover:bg-surface/80 active:bg-surface transition-colors cursor-pointer disabled:opacity-30 disabled:cursor-not-allowed focus:outline-none">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                                            </svg>
                                        </button>
                                    </div>

                                    <button type="submit"
                                            class="flex-1 h-11 sm:h-12 px-5 rounded-xl bg-emas hover:bg-[#E2B755] text-bg font-semibold text-xs sm:text-sm flex items-center justify-center space-x-2 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-emas focus:ring-offset-2 focus:ring-offset-bg cursor-pointer whitespace-nowrap">
                                        <svg class="w-4 h-4 text-bg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                        </svg>
                                        <span>Tambah ke Keranjang</span>
                                    </button>
                                </form>
                            @else
                                <button type="button"
                                        disabled
                                        class="w-full sm:flex-1 h-11 sm:h-12 px-5 rounded-xl bg-surface-2 text-teks-redup/50 border border-line cursor-not-allowed text-xs sm:text-sm font-medium flex items-center justify-center space-x-2 select-none shadow-none">
                                    <svg class="w-4 h-4 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                    <span>Stok Habis</span>
                                </button>
                            @endif

                            <!-- Tombol Bantuan Layanan / WhatsApp Memakai Nilai Kontak Dinas (Instruksi Mil 3) -->
                            <a href="https://wa.me/?text={{ urlencode('Halo Layanan Pelanggan ' . config('daerah.nama_platform') . ', saya ingin bertanya mengenai produk: ' . $product->nama . ' (Kode: ' . $product->slug . ')') }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="w-full sm:w-auto h-11 sm:h-12 px-4 rounded-xl bg-surface hover:bg-surface-2 text-emas hover:text-teks border border-line hover:border-emas text-xs sm:text-sm font-medium flex items-center justify-center space-x-2 transition-colors whitespace-nowrap">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                                <span>Bantuan Layanan: {{ config('daerah.kontak_dinas.telepon') }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rekomendasi Produk Terkait Lainnya -->
            @if($produkLain->count() > 0)
                <div class="mt-16 sm:mt-20 pt-10 border-t border-line">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <span class="text-xs uppercase tracking-widest text-emas font-semibold block mb-1">
                                Koleksi Serupa
                            </span>
                            <h2 class="text-xl sm:text-2xl font-serif font-bold text-teks">
                                Karya {{ $product->category->nama }} Lainnya
                            </h2>
                        </div>
                        <a href="{{ route('produk.index', ['kategori' => $product->category->slug]) }}"
                           class="text-xs text-emas hover:underline font-medium">
                            Lihat Semua &rarr;
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($produkLain as $pLain)
                            <x-produk.card :product="$pLain" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    @if($product->stok > 0)
        <!-- Script Interaksi Jumlah Produk Kustom Minimalis -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const btnMinus = document.getElementById('btn-minus');
                const btnPlus = document.getElementById('btn-plus');
                const qtyInput = document.getElementById('qty');

                if (btnMinus && btnPlus && qtyInput) {
                    const maxStock = parseInt(qtyInput.getAttribute('max')) || 1;
                    const minQty = 1;

                    function updateButtons() {
                        const currentVal = parseInt(qtyInput.value) || 1;
                        btnMinus.disabled = (currentVal <= minQty);
                        btnPlus.disabled = (currentVal >= maxStock);
                    }

                    btnMinus.addEventListener('click', function () {
                        let currentVal = parseInt(qtyInput.value) || 1;
                        if (currentVal > minQty) {
                            qtyInput.value = currentVal - 1;
                            updateButtons();
                        }
                    });

                    btnPlus.addEventListener('click', function () {
                        let currentVal = parseInt(qtyInput.value) || 1;
                        if (currentVal < maxStock) {
                            qtyInput.value = currentVal + 1;
                            updateButtons();
                        }
                    });

                    updateButtons();
                }
            });
        </script>
    @endif
</x-layouts.app>
