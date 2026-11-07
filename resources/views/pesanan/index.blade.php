<x-layouts.app title="Riwayat Pesanan Saya">
    <div class="relative py-8 sm:py-12 bg-bg min-h-[70vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Breadcrumbs -->
            <nav class="flex items-center space-x-2 text-xs text-teks-redup mb-6">
                <a href="{{ route('home') }}" class="hover:text-emas transition-colors">Beranda</a>
                <span>&rsaquo;</span>
                <span class="text-emas font-medium">Riwayat Pesanan</span>
            </nav>

            <div class="mb-8">
                <h1 class="text-2xl sm:text-3xl font-serif font-bold text-teks tracking-tight">
                    Riwayat Pesanan Saya
                </h1>
                <p class="text-xs sm:text-sm text-teks-redup mt-1">
                    Pantau status pesanan oleh-oleh dan karya kurasi UMKM Anda.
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

            @if($orders->isEmpty())
                <!-- Empty State Riwayat Pesanan -->
                <div class="py-16 sm:py-24 px-4 text-center rounded-2xl bg-surface border border-line relative overflow-hidden">
                    <x-ornamen.kawung-bg opacity="opacity-4" />
                    
                    <div class="relative z-10 max-w-md mx-auto">
                        <div class="w-20 h-20 sm:w-24 sm:h-24 mx-auto mb-6 flex items-center justify-center rounded-2xl bg-surface-2 border border-line">
                            <x-ornamen.gunungan class="w-12 h-12 sm:w-16 sm:h-16 text-emas" />
                        </div>

                        <h2 class="text-xl sm:text-2xl font-serif font-bold text-teks mb-2">
                            Belum Ada Riwayat Pesanan
                        </h2>
                        
                        <p class="text-xs sm:text-sm text-teks-redup mb-8 leading-relaxed">
                            Anda belum pernah melakukan pemesanan di {{ config('daerah.nama_platform') }}. Mulai jelajahi katalog dan nikmati subsidi ongkos kirim resmi ke seluruh Nusantara.
                        </p>

                        <a href="{{ route('produk.index') }}"
                           class="inline-flex items-center space-x-2 px-6 py-3 rounded-lg bg-emas hover:bg-[#E2B755] text-bg font-semibold text-xs sm:text-sm transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-emas focus:ring-offset-2 focus:ring-offset-bg">
                            <span>Mulai Belanja</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            @else
                <!-- Daftar Kartu Pesanan -->
                <div class="space-y-4">
                    @foreach($orders as $order)
                        @php
                            $statusBadge = match ($order->status) {
                                'menunggu_bayar' => ['label' => 'Menunggu Pembayaran', 'class' => 'bg-amber-950/80 text-amber-300 border-amber-700/60'],
                                'dikemas' => ['label' => 'Sedang Dikemas', 'class' => 'bg-sky-950/80 text-sky-300 border-sky-700/60'],
                                'dikirim' => ['label' => 'Dalam Pengiriman', 'class' => 'bg-indigo-950/80 text-indigo-300 border-indigo-700/60'],
                                'selesai' => ['label' => 'Pesanan Selesai', 'class' => 'bg-emerald-950/80 text-emerald-300 border-emerald-700/60'],
                                'dibatalkan' => ['label' => 'Dibatalkan', 'class' => 'bg-rose-950/80 text-rose-300 border-rose-700/60'],
                                default => ['label' => ucfirst($order->status), 'class' => 'bg-surface-2 text-teks-redup border-line'],
                            };
                        @endphp

                        <div class="bg-surface rounded-xl border border-line p-5 transition-colors hover:border-line/90">
                            <!-- Baris Header Pesanan -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-line/60">
                                <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                                    <span class="font-mono font-bold text-emas text-sm">
                                        {{ $order->kode }}
                                    </span>
                                    <span class="text-line">&bull;</span>
                                    <span class="text-xs text-teks-redup">
                                        {{ $order->created_at->format('d M Y, H:i') }} WIB
                                    </span>
                                    <span class="text-line">&bull;</span>
                                    <span class="text-xs text-teks-redup">
                                        Zona: {{ $order->zona_kirim }}
                                    </span>
                                </div>

                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $statusBadge['class'] }} self-start sm:self-auto">
                                    {{ $statusBadge['label'] }}
                                </span>
                            </div>

                            <!-- Ringkasan Produk & Biaya -->
                            <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="space-y-1.5 flex-1 min-w-0 pr-4">
                                    <span class="text-xs text-teks-redup block">Produk yang dibeli:</span>
                                    <div class="space-y-1">
                                        @foreach($order->items as $item)
                                            <div class="text-xs text-teks flex items-center space-x-2">
                                                <span class="text-emas font-semibold">&bull;</span>
                                                <span class="font-medium truncate">{{ $item->nama_produk }}</span>
                                                <span class="text-teks-redup">({{ $item->qty }} buah &times; @rupiah($item->harga))</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="flex items-center justify-between sm:justify-end sm:text-right gap-6 pt-3 sm:pt-0 border-t sm:border-t-0 border-line/60">
                                    <div>
                                        <span class="text-[11px] text-teks-redup block">Total Tagihan:</span>
                                        <span class="text-base sm:text-lg font-serif font-bold text-emas">
                                            @rupiah($order->total)
                                        </span>
                                    </div>

                                    <a href="{{ route('pesanan.show', $order->kode) }}"
                                       class="px-4 py-2 rounded-lg bg-surface-2 hover:bg-line text-xs font-semibold text-emas hover:text-teks border border-line hover:border-emas transition-colors whitespace-nowrap">
                                        Lihat Rincian &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Paginasi -->
                    <div class="pt-4">
                        {{ $orders->links() }}
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-layouts.app>
