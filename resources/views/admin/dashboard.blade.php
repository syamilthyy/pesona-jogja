<x-layouts.dashboard title="Dasbor Admin Daerah">
    <!-- Header Dasbor Admin -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-line pb-6">
            <div>
                <div class="flex items-center space-x-3 mb-2">
                    <span class="px-2.5 py-1 rounded bg-emas/10 text-emas border border-emas/30 text-xs font-semibold">
                        {{ config('daerah.dinas', 'Dinas Koperasi dan UMKM') }}
                    </span>
                    <span class="text-xs text-teks-redup">
                        Wilayah: <strong class="text-teks">{{ config('daerah.daerah', 'Daerah Istimewa Yogyakarta') }}</strong>
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-serif font-bold text-emas">
                    Pengawasan & Kurasi UMKM Daerah
                </h1>
                <p class="text-sm text-teks-redup mt-1 max-w-2xl">
                    Pantau pertumbuhan UMKM binaan, seleksi kelayakan produk yang tayang ke publik, serta realisasi subsidi ongkos kirim hasil kemitraan Pemda dan BPD.
                </p>
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.produk.index') }}"
                   class="px-4 py-2 bg-emas text-bg text-sm font-semibold rounded-lg hover:bg-[#c2963d] transition-all shadow">
                    Kurasi Produk
                </a>
                <a href="{{ route('admin.umkm.index') }}"
                   class="px-4 py-2 bg-surface-2 hover:bg-line text-teks text-sm font-medium rounded-lg border border-line transition-all">
                    Daftar UMKM
                </a>
            </div>
        </div>
    </div>

    <!-- 4 Kartu Metrik Statistik Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <!-- Metrik 1: UMKM Terkurasi -->
        <div class="bg-surface border border-line rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-teks-redup uppercase tracking-wider">UMKM Terkurasi</span>
                <span class="p-2 rounded-lg bg-surface-2 border border-line text-emas">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-bold text-teks">{{ $totalUmkmTerkurasi }} <span class="text-xs font-normal text-teks-redup font-mono">/ {{ $totalUmkm }} UMKM</span></div>
            <p class="text-xs text-teks-redup mt-1.5 flex items-center">
                <span class="w-2 h-2 rounded-full bg-emerald-400 inline-block mr-1.5"></span>
                Mitra Resmi Pemda {{ config('daerah.daerah') }}
            </p>
        </div>

        <!-- Metrik 2: Produk Aktif & Nonaktif -->
        <div class="bg-surface border border-line rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-teks-redup uppercase tracking-wider">Katalog Produk</span>
                <span class="p-2 rounded-lg bg-surface-2 border border-line text-sky-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-bold text-teks">{{ $totalProdukAktif }} <span class="text-xs font-normal text-emerald-400">Aktif</span></div>
            <p class="text-xs text-teks-redup mt-1.5 flex items-center">
                <span class="w-2 h-2 rounded-full bg-amber-400 inline-block mr-1.5"></span>
                {{ $totalProdukNonaktif }} Produk Nonaktif / Diarsipkan
            </p>
        </div>

        <!-- Metrik 3: Total Transaksi Pesanan -->
        <div class="bg-surface border border-line rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-teks-redup uppercase tracking-wider">Total Transaksi</span>
                <span class="p-2 rounded-lg bg-surface-2 border border-line text-amber-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-bold text-teks">{{ $totalPesanan }} <span class="text-xs font-normal text-teks-redup font-mono">Pesanan</span></div>
            <p class="text-xs text-teks-redup mt-1.5">
                Alur B2G2C seluruh penjual daerah
            </p>
        </div>

        <!-- Metrik 4: Subsidi Ongkir Tersalurkan -->
        <div class="bg-surface border border-line rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-teks-redup uppercase tracking-wider">Subsidi Ongkir Tersalur</span>
                <span class="p-2 rounded-lg bg-surface-2 border border-line text-emerald-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <div class="text-xl sm:text-2xl font-bold text-emas">
                Rp{{ number_format($totalSubsidiDisalurkan, 0, ',', '.') }}
            </div>
            <p class="text-xs text-teks-redup mt-1.5">
                Didukung sponsor: {{ config('daerah.sponsor', 'Bank BPD') }}
            </p>
        </div>
    </div>

    <!-- Grid Konten: 5 Pesanan Terbaru & 5 Produk Terbaru -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- 5 Pesanan Terbaru -->
        <div class="bg-surface border border-line rounded-xl p-6">
            <div class="flex items-center justify-between border-b border-line pb-4 mb-4">
                <div>
                    <h2 class="text-lg font-serif font-bold text-emas">Pesanan Terbaru di Daerah</h2>
                    <p class="text-xs text-teks-redup">Pengawasan transaksi logistik masuk</p>
                </div>
                <a href="{{ route('admin.pesanan.index') }}" class="text-xs text-emas hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            @if ($pesananTerbaru->isEmpty())
                <div class="py-12 text-center text-teks-redup text-sm">
                    Belum ada data transaksi pesanan yang masuk.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="text-teks-redup border-b border-line/60">
                            <tr>
                                <th class="py-2.5 font-medium">Kode</th>
                                <th class="py-2.5 font-medium">Penerima</th>
                                <th class="py-2.5 font-medium">Status</th>
                                <th class="py-2.5 font-medium text-right">Subsidi</th>
                                <th class="py-2.5 font-medium text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line/40 text-teks">
                            @foreach ($pesananTerbaru as $order)
                                <tr class="hover:bg-surface-2/60 transition-colors">
                                    <td class="py-3 font-mono font-medium text-emas">
                                        {{ $order->kode }}
                                    </td>
                                    <td class="py-3">
                                        <div class="font-medium text-teks">{{ $order->nama_penerima }}</div>
                                        <div class="text-[11px] text-teks-redup">{{ $order->zona_kirim }}</div>
                                    </td>
                                    <td class="py-3">
                                        @php
                                            $badgeClass = match($order->status) {
                                                'menunggu_bayar' => 'bg-amber-950/60 text-amber-300 border-amber-800/40',
                                                'dikemas' => 'bg-sky-950/60 text-sky-300 border-sky-800/40',
                                                'dikirim' => 'bg-indigo-950/60 text-indigo-300 border-indigo-800/40',
                                                'selesai' => 'bg-emerald-950/60 text-emerald-300 border-emerald-800/40',
                                                'dibatalkan' => 'bg-rose-950/60 text-rose-300 border-rose-800/40',
                                                default => 'bg-surface-2 text-teks-redup border-line',
                                            };
                                            $statusLabel = match($order->status) {
                                                'menunggu_bayar' => 'Menunggu Bayar',
                                                'dikemas' => 'Dikemas',
                                                'dikirim' => 'Dikirim',
                                                'selesai' => 'Selesai',
                                                'dibatalkan' => 'Dibatalkan',
                                                default => $order->status,
                                            };
                                        @endphp
                                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-medium border {{ $badgeClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-right font-mono text-emerald-400">
                                        Rp{{ number_format($order->subsidi_ongkir, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 text-right">
                                        <a href="{{ route('admin.pesanan.show', $order->id) }}"
                                           class="px-2 py-1 rounded bg-surface-2 hover:bg-line border border-line text-[11px] text-teks transition-colors">
                                            Rincian
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- 5 Produk Terbaru -->
        <div class="bg-surface border border-line rounded-xl p-6">
            <div class="flex items-center justify-between border-b border-line pb-4 mb-4">
                <div>
                    <h2 class="text-lg font-serif font-bold text-emas">Pemantauan Produk Daerah</h2>
                    <p class="text-xs text-teks-redup">Status kurasi produk UMKM terkini</p>
                </div>
                <a href="{{ route('admin.produk.index') }}" class="text-xs text-emas hover:underline">
                    Kelola Semua &rarr;
                </a>
            </div>

            @if ($produkTerbaru->isEmpty())
                <div class="py-12 text-center text-teks-redup text-sm">
                    Belum ada produk yang terdaftar di sistem.
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($produkTerbaru as $produk)
                        <div class="flex items-center justify-between p-3 rounded-lg bg-surface-2 border border-line/60">
                            <div class="flex items-center space-x-3 min-w-0">
                                <div class="w-10 h-10 rounded bg-[#0F0D0C] border border-line flex items-center justify-center shrink-0 overflow-hidden">
                                    @if ($produk->foto_url)
                                        <img src="{{ $produk->foto_url }}" alt="" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-[10px] text-teks-redup font-mono">PJ</span>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-xs font-semibold text-teks truncate">
                                        {{ $produk->nama }}
                                    </h3>
                                    <p class="text-[11px] text-teks-redup truncate">
                                        {{ $produk->umkmProfile->nama_usaha ?? 'UMKM' }} &bull; {{ $produk->category->nama ?? '-' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center space-x-3 shrink-0 ml-2">
                                <span class="text-xs font-mono font-medium text-emas">
                                    Rp{{ number_format($produk->harga, 0, ',', '.') }}
                                </span>
                                @if ($produk->is_active)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-950/60 text-emerald-300 border border-emerald-800/40">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-rose-950/60 text-rose-300 border border-rose-800/40">
                                        Nonaktif
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-layouts.dashboard>
