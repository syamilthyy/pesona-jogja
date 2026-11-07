<x-layouts.app title="Keranjang Belanja">
    <div class="relative py-8 sm:py-12 bg-bg min-h-[70vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Breadcrumbs -->
            <nav class="flex items-center space-x-2 text-xs text-teks-redup mb-6">
                <a href="{{ route('home') }}" class="hover:text-emas transition-colors">Beranda</a>
                <span>&rsaquo;</span>
                <span class="text-emas font-medium">Keranjang Belanja</span>
            </nav>

            <!-- Judul Halaman -->
            <div class="mb-8">
                <h1 class="text-2xl sm:text-3xl font-serif font-bold text-teks tracking-tight">
                    Keranjang Belanja
                </h1>
                <p class="text-xs sm:text-sm text-teks-redup mt-1">
                    Kelola oleh-oleh dan karya terkurasi yang siap Anda bawa pulang.
                </p>
            </div>

            <!-- Pesan Notifikasi -->
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-950/60 border border-emerald-800/60 text-emerald-300 text-xs sm:text-sm flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 rounded-xl bg-rose-950/60 border border-rose-800/60 text-rose-300 text-xs sm:text-sm flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @if(session('info'))
                <div class="mb-6 p-4 rounded-xl bg-amber-950/60 border border-amber-800/60 text-amber-300 text-xs sm:text-sm flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('info') }}</span>
                    </div>
                </div>
            @endif

            @if($items->isEmpty())
                <!-- Empty State Berornamen Gunungan (SPEC.md Bagian 5 & 6) -->
                <div class="py-16 sm:py-24 px-4 text-center rounded-2xl bg-surface border border-line relative overflow-hidden">
                    <x-ornamen.kawung-bg opacity="opacity-4" />
                    
                    <div class="relative z-10 max-w-md mx-auto">
                        <div class="w-20 h-20 sm:w-24 sm:h-24 mx-auto mb-6 flex items-center justify-center rounded-2xl bg-surface-2 border border-line">
                            <x-ornamen.gunungan class="w-12 h-12 sm:w-16 sm:h-16 text-emas" />
                        </div>

                        <h2 class="text-xl sm:text-2xl font-serif font-bold text-teks mb-2">
                            Keranjang Belanja Masih Kosong
                        </h2>
                        
                        <p class="text-xs sm:text-sm text-teks-redup mb-8 leading-relaxed">
                            Belum ada produk oleh-oleh khas {{ config('daerah.daerah', 'DIY') }} yang Anda masukkan. Temukan batik asli, kerajinan perak, dan kuliner terkurasi langsung dari perajin lokal.
                        </p>

                        <a href="{{ route('produk.index') }}"
                           class="inline-flex items-center space-x-2 px-6 py-3 rounded-lg bg-emas hover:bg-[#E2B755] text-bg font-semibold text-xs sm:text-sm transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-emas focus:ring-offset-2 focus:ring-offset-bg">
                            <span>Jelajahi Katalog Produk</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            @else
                <!-- Daftar Barang & Ringkasan Checkout -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    
                    <!-- Sisi Kiri: Daftar Produk Keranjang (8 kolom) -->
                    <div class="lg:col-span-8 space-y-4">
                        @foreach($items as $item)
                            <div class="bg-surface rounded-xl border border-line p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 transition-colors hover:border-line/90">
                                
                                <!-- Foto Produk & Info Utama -->
                                <div class="flex items-start sm:items-center space-x-4 flex-1 min-w-0">
                                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-lg bg-surface-2 border border-line overflow-hidden shrink-0 flex items-center justify-center">
                                        @if($item->product->foto_url)
                                            <img src="{{ $item->product->foto_url }}"
                                                 alt="{{ $item->product->nama }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex flex-col items-center justify-center p-2 text-center bg-surface-2">
                                                <x-ornamen.gunungan class="w-6 h-6 text-emas/60 mb-0.5" />
                                                <span class="text-[9px] text-teks-redup/70">Foto Karya</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center space-x-2 mb-1">
                                            <span class="text-[10px] uppercase font-semibold text-emas tracking-wider">
                                                {{ $item->product->category->nama ?? 'Produk Daerah' }}
                                            </span>
                                            <span class="text-line text-xs">&bull;</span>
                                            <span class="text-[11px] text-teks-redup truncate">
                                                {{ $item->product->umkmProfile->nama_usaha ?? 'Mitra UMKM' }}
                                            </span>
                                        </div>
                                        
                                        <a href="{{ route('produk.show', $item->product->slug) }}"
                                           class="text-sm sm:text-base font-serif font-bold text-teks hover:text-emas transition-colors block truncate">
                                            {{ $item->product->nama }}
                                        </a>

                                        <div class="text-xs text-teks-redup mt-0.5">
                                            Harga satuan: <span class="text-teks font-medium">@rupiah($item->product->harga)</span>
                                            <span class="mx-1 text-line">&bull;</span>
                                            <span>Sisa stok: {{ $item->product->stok }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Pengaturan Qty, Subtotal & Tombol Hapus -->
                                <div class="w-full sm:w-auto flex sm:flex-col items-center sm:items-end justify-between sm:justify-center border-t sm:border-t-0 border-line/60 pt-3 sm:pt-0 gap-3">
                                    <div class="text-right">
                                        <span class="text-[10px] text-teks-redup block sm:inline">Subtotal:</span>
                                        <span class="text-sm sm:text-base font-bold text-emas font-serif">
                                            @rupiah($item->subtotal)
                                        </span>
                                    </div>

                                    <div class="flex items-center space-x-3">
                                        <!-- Form Ubah Kuantitas -->
                                        <form action="{{ route('keranjang.update', $item->product_id) }}" method="POST" class="flex items-center space-x-2">
                                            @csrf
                                            @method('PATCH')
                                            
                                            <!-- Grup Tombol Jumlah Kustom (- | qty | +) -->
                                            <div class="inline-flex items-center rounded-lg bg-surface-2 border border-line overflow-hidden shrink-0 h-8 select-none shadow-inner"
                                                 role="group"
                                                 aria-label="Ubah jumlah item">
                                                <button type="button"
                                                        data-action="decrease"
                                                        data-target="qty_{{ $item->product_id }}"
                                                        aria-label="Kurangi jumlah"
                                                        class="w-7 h-full flex items-center justify-center text-teks-redup hover:text-emas hover:bg-surface/80 active:bg-surface transition-colors cursor-pointer disabled:opacity-30 disabled:cursor-not-allowed focus:outline-none">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4" />
                                                    </svg>
                                                </button>

                                                <input type="number"
                                                       id="qty_{{ $item->product_id }}"
                                                       name="qty"
                                                       value="{{ $item->qty }}"
                                                       min="1"
                                                       max="{{ $item->product->stok }}"
                                                       readonly
                                                       class="w-9 h-full bg-surface border-x border-line text-center text-xs font-bold text-teks focus:outline-none select-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none cursor-default"
                                                       aria-live="polite">

                                                <button type="button"
                                                        data-action="increase"
                                                        data-target="qty_{{ $item->product_id }}"
                                                        aria-label="Tambah jumlah"
                                                        class="w-7 h-full flex items-center justify-center text-teks-redup hover:text-emas hover:bg-surface/80 active:bg-surface transition-colors cursor-pointer disabled:opacity-30 disabled:cursor-not-allowed focus:outline-none">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                </button>
                                            </div>

                                            <button type="submit"
                                                    title="Perbarui jumlah item"
                                                    class="h-8 px-2.5 rounded-lg bg-surface-2 hover:bg-line text-[11px] font-medium text-teks-redup hover:text-emas border border-line transition-colors cursor-pointer whitespace-nowrap">
                                                Ubah
                                            </button>
                                        </form>

                                        <!-- Form Hapus Item -->
                                        <form action="{{ route('keranjang.destroy', $item->product_id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Hapus dari keranjang"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini dari keranjang?')"
                                                    class="p-1.5 rounded hover:bg-rose-950/40 text-teks-redup hover:text-rose-400 transition-colors cursor-pointer"
                                                    aria-label="Hapus {{ $item->product->nama }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                            </div>
                        @endforeach

                        <div class="pt-2 flex justify-between items-center text-xs text-teks-redup">
                            <a href="{{ route('produk.index') }}" class="hover:text-emas transition-colors flex items-center space-x-1">
                                <span>&larr;</span>
                                <span>Tambah Produk Lain</span>
                            </a>
                        </div>
                    </div>

                    <!-- Sisi Kanan: Ringkasan Belanja (4 kolom) -->
                    <div class="lg:col-span-4">
                        <div class="bg-surface rounded-xl border border-line p-5 sm:p-6 sticky top-24">
                            <h2 class="text-base font-serif font-bold text-teks mb-4 pb-3 border-b border-line">
                                Ringkasan Belanja
                            </h2>

                            <div class="space-y-3 text-xs mb-6">
                                <div class="flex justify-between items-center">
                                    <span class="text-teks-redup">Subtotal Produk</span>
                                    <span class="text-teks font-bold">@rupiah($subtotal)</span>
                                </div>
                                <div class="flex justify-between items-center text-emerald-400">
                                    <span class="flex items-center space-x-1">
                                        <span>Subsidi Ongkir</span>
                                        <span class="text-[10px] px-1.5 py-0.5 rounded bg-emerald-950/80 border border-emerald-800/60 font-semibold">
                                            {{ config('daerah.subsidi_persen', 50) }}%
                                        </span>
                                    </span>
                                    <span class="text-[11px] italic">Dihitung saat checkout</span>
                                </div>
                            </div>

                            <!-- Penjelasan Subsidi Bank BPD DIY -->
                            <div class="bg-surface-2 p-3.5 rounded-lg border border-line text-[11px] text-teks-redup mb-6 space-y-1">
                                <span class="font-semibold text-emas block">Didukung {{ config('daerah.sponsor', 'Bank BPD DIY') }}</span>
                                <p class="leading-relaxed">
                                    Potongan ongkos kirim resmi berlaku ke seluruh zona pengiriman pada halaman pembayaran.
                                </p>
                            </div>

                            <!-- Tombol Lanjut ke Checkout -->
                            <a href="{{ route('checkout') }}"
                               class="w-full py-3.5 px-4 rounded-lg bg-emas hover:bg-[#E2B755] text-bg font-bold text-xs sm:text-sm flex items-center justify-center space-x-2 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-emas focus:ring-offset-2 focus:ring-offset-bg text-center cursor-pointer">
                                <span>Lanjut ke Pembayaran</span>
                                <svg class="w-4 h-4 text-bg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>

                            @guest
                                <p class="text-[11px] text-teks-redup/80 text-center mt-3">
                                    Anda akan diarahkan untuk masuk atau mendaftar sebelum menyelesaikan pesanan.
                                </p>
                            @endguest
                        </div>
                    </div>

                </div>
            @endif

        </div>
    </div>

    @if($items->isNotEmpty())
        <!-- Script Interaksi Jumlah Produk Kustom Keranjang Multi-Baris -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const quantityInputs = document.querySelectorAll('input[id^="qty_"]');

                quantityInputs.forEach(function (input) {
                    const form = input.closest('form');
                    if (!form) return;

                    const decBtn = form.querySelector('button[data-action="decrease"]');
                    const incBtn = form.querySelector('button[data-action="increase"]');
                    const maxStock = parseInt(input.getAttribute('max')) || 1;
                    const minQty = 1;

                    function updateStates() {
                        const currentVal = parseInt(input.value) || 1;
                        if (decBtn) decBtn.disabled = (currentVal <= minQty);
                        if (incBtn) incBtn.disabled = (currentVal >= maxStock);
                    }

                    if (decBtn) {
                        decBtn.addEventListener('click', function () {
                            let currentVal = parseInt(input.value) || 1;
                            if (currentVal > minQty) {
                                input.value = currentVal - 1;
                                updateStates();
                            }
                        });
                    }

                    if (incBtn) {
                        incBtn.addEventListener('click', function () {
                            let currentVal = parseInt(input.value) || 1;
                            if (currentVal < maxStock) {
                                input.value = currentVal + 1;
                                updateStates();
                            }
                        });
                    }

                    updateStates();
                });
            });
        </script>
    @endif
</x-layouts.app>
