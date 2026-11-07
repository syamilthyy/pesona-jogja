<x-layouts.app :title="'Pesanan ' . $order->kode">
    <div class="relative py-8 sm:py-12 bg-bg min-h-[70vh]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Breadcrumbs -->
            <nav class="flex items-center space-x-2 text-xs text-teks-redup mb-6">
                <a href="{{ route('home') }}" class="hover:text-emas transition-colors">Beranda</a>
                <span>&rsaquo;</span>
                <a href="{{ route('pesanan.index') }}" class="hover:text-emas transition-colors">Pesanan Saya</a>
                <span>&rsaquo;</span>
                <span class="text-emas font-medium">{{ $order->kode }}</span>
            </nav>

            <!-- Pesan Notifikasi Flash -->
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

            <!-- Header Rincian Pesanan -->
            @php
                $statusBadge = match ($order->status) {
                    'menunggu_bayar' => ['label' => 'Menunggu Pembayaran', 'class' => 'bg-amber-950/80 text-amber-300 border-amber-700/60'],
                    'dikemas' => ['label' => 'Sedang Dikemas Mitra UMKM', 'class' => 'bg-sky-950/80 text-sky-300 border-sky-700/60'],
                    'dikirim' => ['label' => 'Dalam Pengiriman Kurir', 'class' => 'bg-indigo-950/80 text-indigo-300 border-indigo-700/60'],
                    'selesai' => ['label' => 'Pesanan Selesai', 'class' => 'bg-emerald-950/80 text-emerald-300 border-emerald-700/60'],
                    'dibatalkan' => ['label' => 'Pesanan Dibatalkan', 'class' => 'bg-rose-950/80 text-rose-300 border-rose-700/60'],
                    default => ['label' => ucfirst($order->status), 'class' => 'bg-surface-2 text-teks-redup border-line'],
                };
            @endphp

            <div class="bg-surface rounded-xl border border-line p-5 sm:p-6 mb-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-line">
                    <div>
                        <span class="text-xs text-teks-redup block mb-1">Kode Pesanan</span>
                        <div class="flex items-center space-x-3">
                            <h1 class="text-xl sm:text-2xl font-mono font-bold text-emas tracking-wider">
                                {{ $order->kode }}
                            </h1>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $statusBadge['class'] }}">
                                {{ $statusBadge['label'] }}
                            </span>
                        </div>
                    </div>

                    <div class="text-left sm:text-right text-xs text-teks-redup space-y-0.5">
                        <div>Waktu Pesan: <span class="text-teks font-medium">{{ $order->created_at->format('d M Y, H:i') }} WIB</span></div>
                        @if($order->dibayar_pada)
                            <div class="text-emerald-400 font-medium">
                                Waktu Bayar: {{ $order->dibayar_pada->format('d M Y, H:i') }} WIB
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Bagian Tombol Bayar Simulasi jika Menunggu Bayar -->
                @if($order->status === 'menunggu_bayar')
                    <div class="mt-5 p-4 rounded-xl bg-surface-2 border border-emas/40 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center space-x-1.5 text-emas font-bold text-xs sm:text-sm">
                                <svg class="w-4 h-4 text-emas" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Simulasi Pembayaran Instan (Presentasi C6)</span>
                            </div>
                            <p class="text-xs text-teks-redup max-w-xl leading-relaxed">
                                Klik tombol di samping untuk mensimulasikan pelunasan pesanan secara langsung. Status pesanan akan otomatis berubah menjadi <strong>Dikemas</strong>.
                            </p>
                        </div>

                        <form action="{{ route('pesanan.bayar', $order->kode) }}" method="POST" class="shrink-0 w-full sm:w-auto">
                            @csrf
                            <button type="submit"
                                    class="w-full sm:w-auto px-6 py-3 rounded-lg bg-emas hover:bg-[#E2B755] text-bg font-bold text-xs sm:text-sm flex items-center justify-center space-x-2 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-emas focus:ring-offset-2 focus:ring-offset-bg cursor-pointer">
                                <svg class="w-4 h-4 text-bg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Bayar (Simulasi)</span>
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <!-- Grid Konten: Rincian Barang & Pengiriman -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                
                <!-- Sisi Kiri: Daftar Barang Snapshot (7 kolom) -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="bg-surface rounded-xl border border-line p-5 sm:p-6">
                        <h2 class="text-sm font-semibold text-teks uppercase tracking-wider pb-3 border-b border-line mb-4">
                            Daftar Produk Terpesan
                        </h2>

                        <div class="divide-y divide-line/60">
                            @foreach($order->items as $item)
                                <div class="py-3.5 flex items-start justify-between gap-4 text-xs">
                                    <div class="space-y-1 min-w-0 flex-1">
                                        <span class="font-bold text-teks text-sm block">
                                            {{ $item->nama_produk }}
                                        </span>
                                        <div class="text-[11px] text-teks-redup flex items-center space-x-1.5">
                                            <span>Mitra UMKM:</span>
                                            <span class="text-emas font-medium">{{ $item->umkmProfile->nama_usaha ?? 'Mitra Daerah' }}</span>
                                        </div>
                                        <div class="text-teks-redup">
                                            {{ $item->qty }} buah &times; @rupiah($item->harga)
                                        </div>
                                    </div>

                                    <div class="text-right shrink-0">
                                        <span class="text-xs text-teks-redup block">Subtotal</span>
                                        <span class="text-sm font-serif font-bold text-emas">
                                            @rupiah($item->harga * $item->qty)
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Informasi Pengiriman -->
                    <div class="bg-surface rounded-xl border border-line p-5 sm:p-6 space-y-3">
                        <h2 class="text-sm font-semibold text-teks uppercase tracking-wider pb-3 border-b border-line">
                            Tujuan Pengiriman
                        </h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs pt-1">
                            <div>
                                <span class="text-teks-redup block mb-0.5">Nama Penerima:</span>
                                <span class="font-bold text-teks">{{ $order->nama_penerima }}</span>
                            </div>
                            <div>
                                <span class="text-teks-redup block mb-0.5">Nomor Telepon:</span>
                                <span class="font-bold text-teks">{{ $order->telepon }}</span>
                            </div>
                            <div>
                                <span class="text-teks-redup block mb-0.5">Zona Tujuan:</span>
                                <span class="font-bold text-teks">{{ $order->zona_kirim }}</span>
                            </div>
                            <div>
                                <span class="text-teks-redup block mb-0.5">Layanan Ekspedisi:</span>
                                <span class="font-medium text-emerald-400">Reguler (Subsidi Daerah)</span>
                            </div>
                            <div class="sm:col-span-2 pt-2 border-t border-line/60">
                                <span class="text-teks-redup block mb-0.5">Alamat Lengkap:</span>
                                <p class="text-teks leading-relaxed">{{ $order->alamat }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sisi Kanan: Rincian Pembayaran (5 kolom) -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="bg-surface rounded-xl border border-line p-5 sm:p-6 space-y-4">
                        <h2 class="text-sm font-semibold text-teks uppercase tracking-wider pb-3 border-b border-line">
                            Rincian Pembayaran
                        </h2>

                        <div class="space-y-3 text-xs">
                            <div class="flex justify-between items-center">
                                <span class="text-teks-redup">Subtotal Produk</span>
                                <span class="text-teks font-bold">@rupiah($order->subtotal)</span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-teks-redup">Ongkos Kirim Asli</span>
                                <span class="text-teks font-medium">@rupiah($order->ongkir)</span>
                            </div>

                            <div class="flex justify-between items-center text-emerald-400">
                                <span class="flex items-center space-x-1">
                                    <span>Subsidi Ongkir Pemda</span>
                                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-emerald-950/80 border border-emerald-800/60 font-semibold">
                                        -{{ config('daerah.subsidi_persen', 50) }}%
                                    </span>
                                </span>
                                <span class="font-bold">-@rupiah($order->subsidi_ongkir)</span>
                            </div>

                            <div class="pt-3 border-t border-line flex justify-between items-baseline">
                                <span class="text-sm font-bold text-teks">Total Pembayaran</span>
                                <span class="text-xl font-serif font-bold text-emas">
                                    @rupiah($order->total)
                                </span>
                            </div>
                        </div>

                        <!-- Keterangan Sponsor -->
                        <div class="bg-surface-2 p-3.5 rounded-lg border border-line text-[11px] text-teks-redup space-y-1">
                            <span class="font-semibold text-emas block">Sponsor Logistik:</span>
                            <p class="leading-relaxed">
                                Subsidi biaya pengiriman resmi ditanggung oleh <strong>{{ config('daerah.sponsor') }}</strong> dalam rangka pemberdayaan UMKM {{ config('daerah.daerah') }}.
                            </p>
                        </div>

                        <div class="pt-2">
                            <a href="{{ route('pesanan.index') }}"
                               class="w-full py-2.5 px-3 rounded-lg bg-surface-2 hover:bg-line text-teks-redup hover:text-teks border border-line text-xs font-semibold flex items-center justify-center space-x-2 transition-colors">
                                <span>&larr;</span>
                                <span>Kembali ke Riwayat Pesanan</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-layouts.app>
