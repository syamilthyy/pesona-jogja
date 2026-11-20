<x-layouts.dashboard title="Dasbor Penjual">
    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-line mb-8">
        <div>
            <div class="flex items-center space-x-2">
                <h1 class="text-2xl sm:text-3xl font-serif font-bold text-emas tracking-tight">
                    Dasbor Penjual &bull; Dasbor Toko {{ $umkm->nama_usaha }}
                </h1>
                @if ($umkm->is_curated)
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-medium bg-surface-2 border border-emas/40 text-emas">
                        Mitra Terkurasi
                    </span>
                @endif
            </div>
            <p class="text-xs sm:text-sm text-teks-redup mt-1">
                Wilayah: <strong>{{ $umkm->wilayah }}</strong> &bull; Binaan {{ config('daerah.dinas') }}
            </p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('penjual.produk.create') }}"
               class="px-4 py-2 bg-emas hover:bg-emas/90 text-bg text-xs sm:text-sm font-semibold rounded-lg transition-colors flex items-center space-x-2 cursor-pointer shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Produk</span>
            </a>
            <a href="{{ route('umkm.show', $umkm->id) }}" target="_blank"
               class="px-3.5 py-2 bg-surface-2 hover:bg-line border border-line text-xs sm:text-sm text-teks font-medium rounded-lg transition-colors flex items-center space-x-1.5 cursor-pointer">
                <span>Halaman Toko</span>
                <svg class="w-3.5 h-3.5 text-teks-redup" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>
        </div>
    </div>

    <!-- Kartu Metrik Ringkas (Polos & Fungsional) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
        <!-- Metrik 1: Total Produk -->
        <div class="bg-surface border border-line rounded-xl p-5 shadow-sm">
            <div class="text-xs font-medium text-teks-redup uppercase tracking-wider mb-2">Total Produk</div>
            <div class="text-2xl sm:text-3xl font-bold text-teks font-mono">{{ $totalProduk }}</div>
            <div class="text-[11px] text-teks-redup mt-2">Koleksi terdaftar di toko</div>
        </div>

        <!-- Metrik 2: Produk Aktif -->
        <div class="bg-surface border border-line rounded-xl p-5 shadow-sm">
            <div class="text-xs font-medium text-teks-redup uppercase tracking-wider mb-2">Produk Aktif</div>
            <div class="text-2xl sm:text-3xl font-bold text-emerald-400 font-mono">{{ $produkAktif }}</div>
            <div class="text-[11px] text-teks-redup mt-2">Tayang di katalog pembeli</div>
        </div>

        <!-- Metrik 3: Perlu Diproses -->
        <div class="bg-surface border {{ $pesananPerluDiproses > 0 ? 'border-amber-500/60 bg-amber-950/20' : 'border-line' }} rounded-xl p-5 shadow-sm">
            <div class="text-xs font-medium text-teks-redup uppercase tracking-wider mb-2">Perlu Dikemas</div>
            <div class="text-2xl sm:text-3xl font-bold {{ $pesananPerluDiproses > 0 ? 'text-amber-400' : 'text-teks' }} font-mono">
                {{ $pesananPerluDiproses }}
            </div>
            <div class="text-[11px] text-teks-redup mt-2">Pesanan siap untuk dikirim</div>
        </div>

        <!-- Metrik 4: Pesanan Selesai -->
        <div class="bg-surface border border-line rounded-xl p-5 shadow-sm">
            <div class="text-xs font-medium text-teks-redup uppercase tracking-wider mb-2">Pesanan Selesai</div>
            <div class="text-2xl sm:text-3xl font-bold text-emas font-mono">{{ $pesananSelesai }}</div>
            <div class="text-[11px] text-teks-redup mt-2">Transaksi berhasil tuntas</div>
        </div>
    </div>

    <!-- Bagian Pesanan Masuk Terbaru -->
    <div class="bg-surface border border-line rounded-xl overflow-hidden shadow-sm">
        <div class="p-5 sm:p-6 border-b border-line flex items-center justify-between">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-teks">Pesanan Masuk Terbaru</h2>
                <p class="text-xs text-teks-redup mt-0.5">Pesanan dari pembeli yang berisi produk milik toko Anda</p>
            </div>
            <a href="{{ route('penjual.pesanan.index') }}" class="text-xs text-emas hover:underline font-medium">
                Lihat Semua Pesanan &rarr;
            </a>
        </div>

        @if ($pesananTerbaru->isEmpty())
            <div class="p-8 text-center">
                <p class="text-sm text-teks-redup">Belum ada pesanan masuk untuk produk toko Anda.</p>
                <div class="mt-4">
                    <a href="{{ route('penjual.produk.create') }}" class="text-xs text-emas underline hover:text-emas/80">
                        Tambah produk untuk mulai berjualan
                    </a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-surface-2 text-teks-redup uppercase text-[11px] tracking-wider border-b border-line">
                        <tr>
                            <th class="py-3 px-4 font-semibold">Kode Pesanan</th>
                            <th class="py-3 px-4 font-semibold">Tanggal</th>
                            <th class="py-3 px-4 font-semibold">Penerima</th>
                            <th class="py-3 px-4 font-semibold">Produk Toko Anda</th>
                            <th class="py-3 px-4 font-semibold">Status Pesanan</th>
                            <th class="py-3 px-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($pesananTerbaru as $order)
                            @php
                                $statusBadge = match ($order->status) {
                                    'menunggu_bayar' => 'bg-amber-950/60 text-amber-300 border-amber-600/40',
                                    'dikemas' => 'bg-sky-950/60 text-sky-300 border-sky-600/40',
                                    'dikirim' => 'bg-purple-950/60 text-purple-300 border-purple-600/40',
                                    'selesai' => 'bg-emerald-950/60 text-emerald-300 border-emerald-600/40',
                                    'dibatalkan' => 'bg-rose-950/60 text-rose-300 border-rose-600/40',
                                    default => 'bg-surface-2 text-teks-redup border-line',
                                };
                                $statusLabel = match ($order->status) {
                                    'menunggu_bayar' => 'Menunggu Bayar',
                                    'dikemas' => 'Dikemas',
                                    'dikirim' => 'Dikirim',
                                    'selesai' => 'Selesai',
                                    'dibatalkan' => 'Dibatalkan',
                                    default => ucfirst($order->status),
                                };
                            @endphp
                            <tr class="hover:bg-surface-2/50 transition-colors">
                                <td class="py-3.5 px-4 font-mono font-medium text-emas">
                                    {{ $order->kode }}
                                </td>
                                <td class="py-3.5 px-4 text-teks-redup text-xs">
                                    {{ $order->created_at->format('d M Y, H:i') }} WIB
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-medium text-teks">{{ $order->nama_penerima }}</div>
                                    <div class="text-[11px] text-teks-redup">{{ $order->zona_kirim }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-xs">
                                    <ul class="space-y-1">
                                        @foreach ($order->items as $item)
                                            <li class="text-teks truncate max-w-xs">
                                                {{ $item->qty }}x {{ $item->nama_produk }}
                                                <span class="text-teks-redup">(@rupiah($item->harga))</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 text-xs rounded-full border {{ $statusBadge }} font-medium inline-block">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <a href="{{ route('penjual.pesanan.show', $order->id) }}"
                                       class="px-3 py-1.5 rounded-lg bg-surface-2 hover:bg-line border border-line text-xs text-teks hover:text-emas font-medium transition-colors inline-block">
                                        Kelola &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-layouts.dashboard>
