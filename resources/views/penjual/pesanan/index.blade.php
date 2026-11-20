<x-layouts.dashboard title="Pesanan Masuk">
    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-line mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-serif font-bold text-emas tracking-tight">
                Pesanan Masuk
            </h1>
            <p class="text-xs sm:text-sm text-teks-redup mt-1">
                Kelola pesanan pembeli yang memuat produk dari toko <strong>{{ $umkm->nama_usaha }}</strong>
            </p>
        </div>
    </div>

    <!-- Filter Status & Pencarian -->
    <div class="bg-surface border border-line rounded-xl p-4 mb-6 shadow-sm space-y-3">
        <!-- Filter Tab Status Cepat -->
        <div class="flex items-center space-x-2 overflow-x-auto pb-2 text-xs">
            <a href="{{ route('penjual.pesanan.index') }}"
               class="px-3 py-1.5 rounded-lg border transition-colors whitespace-nowrap {{ !request('status') ? 'bg-emas text-bg font-semibold border-emas' : 'bg-surface-2 text-teks-redup border-line hover:text-teks' }}">
                Semua Pesanan
            </a>
            <a href="{{ route('penjual.pesanan.index', ['status' => 'dikemas']) }}"
               class="px-3 py-1.5 rounded-lg border transition-colors whitespace-nowrap {{ request('status') === 'dikemas' ? 'bg-sky-500 text-bg font-semibold border-sky-500' : 'bg-surface-2 text-sky-400 border-line hover:text-sky-300' }}">
                Perlu Dikemas
            </a>
            <a href="{{ route('penjual.pesanan.index', ['status' => 'dikirim']) }}"
               class="px-3 py-1.5 rounded-lg border transition-colors whitespace-nowrap {{ request('status') === 'dikirim' ? 'bg-purple-500 text-bg font-semibold border-purple-500' : 'bg-surface-2 text-purple-400 border-line hover:text-purple-300' }}">
                Dalam Pengiriman
            </a>
            <a href="{{ route('penjual.pesanan.index', ['status' => 'selesai']) }}"
               class="px-3 py-1.5 rounded-lg border transition-colors whitespace-nowrap {{ request('status') === 'selesai' ? 'bg-emerald-500 text-bg font-semibold border-emerald-500' : 'bg-surface-2 text-emerald-400 border-line hover:text-emerald-300' }}">
                Selesai
            </a>
            <a href="{{ route('penjual.pesanan.index', ['status' => 'menunggu_bayar']) }}"
               class="px-3 py-1.5 rounded-lg border transition-colors whitespace-nowrap {{ request('status') === 'menunggu_bayar' ? 'bg-amber-500 text-bg font-semibold border-amber-500' : 'bg-surface-2 text-amber-400 border-line hover:text-amber-300' }}">
                Menunggu Bayar
            </a>
        </div>

        <!-- Form Pencarian -->
        <form method="GET" action="{{ route('penjual.pesanan.index') }}" class="flex flex-col sm:flex-row gap-3 pt-2 border-t border-line">
            @if (request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="flex-grow">
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="Cari berdasarkan kode pesanan, nama pembeli, atau telepon..."
                       class="w-full px-3.5 py-2 rounded-lg bg-surface-2 border border-line text-teks text-xs sm:text-sm focus:border-emas focus:ring-1 focus:ring-emas focus:outline-none transition-colors">
            </div>
            <div class="flex items-center space-x-2">
                <button type="submit"
                        class="px-4 py-2 bg-surface-2 hover:bg-line border border-line text-teks text-xs sm:text-sm font-medium rounded-lg transition-colors cursor-pointer">
                    Cari
                </button>
                @if (request()->hasAny(['q', 'status']))
                    <a href="{{ route('penjual.pesanan.index') }}"
                       class="px-3 py-2 text-xs text-teks-redup hover:text-rose-300 transition-colors">
                        Reset Filter
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Pesanan -->
    <div class="bg-surface border border-line rounded-xl overflow-hidden shadow-sm">
        @if ($orders->isEmpty())
            <div class="p-12 text-center">
                <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-surface-2 border border-line flex items-center justify-center text-teks-redup">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-teks">Tidak ada pesanan ditemukan</h3>
                <p class="text-xs text-teks-redup mt-1">Belum ada pesanan dengan kriteria pencarian ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-surface-2 text-teks-redup uppercase text-[11px] tracking-wider border-b border-line">
                        <tr>
                            <th class="py-3 px-4 font-semibold">Kode Pesanan</th>
                            <th class="py-3 px-4 font-semibold">Tanggal</th>
                            <th class="py-3 px-4 font-semibold">Penerima</th>
                            <th class="py-3 px-4 font-semibold">Produk Toko</th>
                            <th class="py-3 px-4 font-semibold">Status</th>
                            <th class="py-3 px-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($orders as $order)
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
                                <td class="py-3.5 px-4 text-teks-redup text-xs whitespace-nowrap">
                                    {{ $order->created_at->format('d M Y, H:i') }} WIB
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-medium text-teks">{{ $order->nama_penerima }}</div>
                                    <div class="text-[11px] text-teks-redup">{{ $order->telepon }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-xs">
                                    <ul class="space-y-1">
                                        @foreach ($order->items as $item)
                                            <li class="text-teks truncate max-w-xs">
                                                {{ $item->qty }}x {{ $item->nama_produk }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 text-xs rounded-full border {{ $statusBadge }} font-medium inline-block">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <a href="{{ route('penjual.pesanan.show', $order->id) }}"
                                       class="px-3 py-1.5 rounded-lg bg-surface-2 hover:bg-line border border-line text-xs text-teks hover:text-emas font-medium transition-colors inline-block">
                                        Rincian &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="p-4 border-t border-line">
                    {{ $orders->links() }}
                </div>
            @endif
        @endif
    </div>
</x-layouts.dashboard>
