<x-layouts.dashboard title="Rincian Pesanan {{ $order->kode }}">
    <!-- Header Section -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-line pb-6">
        <div>
            <div class="flex items-center space-x-2 text-xs text-teks-redup mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-emas transition-colors">Dasbor</a>
                <span>&bull;</span>
                <a href="{{ route('admin.pesanan.index') }}" class="hover:text-emas transition-colors">Daftar Pesanan</a>
                <span>&bull;</span>
                <span class="text-emas font-mono">{{ $order->kode }}</span>
            </div>
            <div class="flex items-center space-x-3">
                <h1 class="text-2xl font-serif font-bold text-emas">
                    Rincian Transaksi Pesanan
                </h1>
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
                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                    {{ $statusLabel }}
                </span>
            </div>
            <p class="text-xs text-teks-redup mt-1">
                Data transaksi terekam pada {{ $order->created_at->format('d F Y, H:i') }} WIB &bull; Read-only Pengawasan Dinas
            </p>
        </div>

        <a href="{{ route('admin.pesanan.index') }}"
           class="px-4 py-2 bg-surface-2 hover:bg-line text-teks text-xs font-medium rounded-lg border border-line transition-all self-start sm:self-auto">
            &larr; Kembali ke Daftar Pesanan
        </a>
    </div>

    <!-- Grid Informasi Pengiriman & Finansial -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Kolom 1: Penerima & Pengiriman -->
        <div class="bg-surface border border-line rounded-xl p-6">
            <h2 class="text-base font-serif font-bold text-emas mb-4 flex items-center">
                <svg class="w-4 h-4 mr-2 text-emas" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Informasi Penerima & Tujuan
            </h2>

            <dl class="space-y-3 text-xs">
                <div class="flex justify-between py-2 border-b border-line/40">
                    <dt class="text-teks-redup">Nama Penerima</dt>
                    <dd class="font-medium text-teks text-right">{{ $order->nama_penerima }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-line/40">
                    <dt class="text-teks-redup">Nomor Telepon</dt>
                    <dd class="font-mono text-teks text-right">{{ $order->telepon }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-line/40">
                    <dt class="text-teks-redup">Zona Pengiriman</dt>
                    <dd class="font-medium text-emas text-right">{{ $order->zona_kirim }}</dd>
                </div>
                @if ($order->kurir && $order->no_resi)
                    <div class="flex justify-between py-2 border-b border-line/40 bg-surface-2/60 px-2.5 rounded-lg">
                        <dt class="text-teks-redup">Ekspedisi & Resi</dt>
                        <dd class="font-medium text-indigo-300 text-right">{{ $order->kurir }} - <span class="font-mono">{{ $order->no_resi }}</span></dd>
                    </div>
                @endif
                @if ($order->alasan_batal)
                    <div class="py-2 border-b border-line/40 bg-rose-950/20 px-2.5 rounded-lg text-rose-300">
                        <dt class="font-semibold mb-0.5">Alasan Pembatalan:</dt>
                        <dd class="text-xs leading-relaxed">{{ $order->alasan_batal }}</dd>
                    </div>
                @endif
                <div class="flex justify-between py-2 border-b border-line/40">
                    <dt class="text-teks-redup">Akun Pembeli</dt>
                    <dd class="text-teks text-right">{{ $order->user->name ?? '-' }} ({{ $order->user->email ?? '-' }})</dd>
                </div>
                <div class="py-2">
                    <dt class="text-teks-redup mb-1">Alamat Lengkap Pengiriman</dt>
                    <dd class="text-teks bg-surface-2 p-3 rounded-lg border border-line text-xs leading-relaxed">
                        {{ $order->alamat }}
                    </dd>
                </div>
            </dl>
        </div>

        <!-- Kolom 2: Ringkasan Biaya & Subsidi Dinas -->
        <div class="bg-surface border border-line rounded-xl p-6">
            <h2 class="text-base font-serif font-bold text-emas mb-4 flex items-center">
                <svg class="w-4 h-4 mr-2 text-emas" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Rincian Biaya & Subsidi Logistik B2G2C
            </h2>

            <dl class="space-y-3 text-xs">
                <div class="flex justify-between py-2 border-b border-line/40">
                    <dt class="text-teks-redup">Subtotal Produk</dt>
                    <dd class="font-mono text-teks font-medium">Rp{{ number_format($order->subtotal, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-line/40">
                    <dt class="text-teks-redup">Ongkos Kirim Standar</dt>
                    <dd class="font-mono text-teks font-medium">Rp{{ number_format($order->ongkir, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-line/40 bg-emerald-950/20 px-3 rounded-lg">
                    <dt class="text-emerald-400 font-medium">
                        Subsidi Ongkir Pemda & Bank Mitra
                        <span class="block text-[10px] text-teks-redup font-normal">
                            {{ config('daerah.subsidi_persen', 50) }}% ditanggung {{ config('daerah.sponsor', 'Bank BPD') }}
                        </span>
                    </dt>
                    <dd class="font-mono text-emerald-400 font-bold self-center">
                        - Rp{{ number_format($order->subsidi_ongkir, 0, ',', '.') }}
                    </dd>
                </div>
                <div class="flex justify-between py-3 border-t-2 border-line text-sm">
                    <dt class="font-bold text-teks">Total Pembayaran</dt>
                    <dd class="font-mono font-bold text-emas text-base">
                        Rp{{ number_format($order->total, 0, ',', '.') }}
                    </dd>
                </div>
                <div class="pt-2 text-[11px] text-teks-redup">
                    @if ($order->dibayar_pada)
                        <div class="flex items-center text-emerald-400">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Telah disimulasikan bayar pada: {{ $order->dibayar_pada->format('d M Y, H:i') }} WIB
                        </div>
                    @else
                        <div class="flex items-center text-amber-400">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Menunggu simulasi pembayaran oleh pembeli
                        </div>
                    @endif
                </div>
            </dl>
        </div>
    </div>

    <!-- Tabel Daftar Produk yang Dipesan (Snapshot) -->
    <div class="bg-surface border border-line rounded-xl p-6 shadow">
        <h2 class="text-base font-serif font-bold text-emas mb-4 flex items-center">
            <svg class="w-4 h-4 mr-2 text-emas" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
            Daftar Produk Pesanan (Snapshot Transaksi)
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-surface-2/60 text-teks-redup border-b border-line text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-4 font-semibold">Nama Produk</th>
                        <th class="py-3 px-4 font-semibold">UMKM Penjual</th>
                        <th class="py-3 px-4 font-semibold text-right">Harga Satuan</th>
                        <th class="py-3 px-4 font-semibold text-center">Jumlah (Qty)</th>
                        <th class="py-3 px-4 font-semibold text-right">Subtotal Item</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line/60 text-teks">
                    @foreach ($order->items as $item)
                        <tr class="hover:bg-surface-2/40 transition-colors">
                            <td class="py-3.5 px-4 font-medium text-teks">
                                {{ $item->nama_produk }}
                            </td>
                            <td class="py-3.5 px-4 text-teks-redup">
                                {{ $item->umkmProfile->nama_usaha ?? '-' }}
                                <div class="text-[10px] text-teks-redup">{{ $item->umkmProfile->wilayah ?? '' }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono">
                                Rp{{ number_format($item->harga, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-center font-mono font-medium">
                                {{ $item->qty }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono font-bold text-emas">
                                Rp{{ number_format($item->harga * $item->qty, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.dashboard>
