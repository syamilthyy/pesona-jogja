<x-layouts.dashboard title="Daftar Pesanan Daerah">
    <!-- Header Section -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-line pb-6">
        <div>
            <div class="flex items-center space-x-2 text-xs text-teks-redup mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-emas transition-colors">Dasbor</a>
                <span>&bull;</span>
                <span class="text-emas">Daftar Pesanan</span>
            </div>
            <h1 class="text-2xl font-serif font-bold text-emas">
                Seluruh Transaksi Pesanan Daerah
            </h1>
            <p class="text-xs sm:text-sm text-teks-redup mt-1 max-w-2xl">
                Pengawasan transaksi logistik B2G2C dan realisasi subsidi ongkir oleh {{ config('daerah.dinas') }} dan {{ config('daerah.sponsor') }} (read-only).
            </p>
        </div>
    </div>

    <!-- Filter & Pencarian Bar -->
    <div class="bg-surface border border-line rounded-xl p-4 mb-6 shadow">
        <form method="GET" action="{{ route('admin.pesanan.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <!-- Pencarian -->
            <div>
                <label class="block text-[11px] font-medium text-teks-redup mb-1">Cari Kode / Penerima</label>
                <input type="text"
                       name="q"
                       value="{{ $search ?? '' }}"
                       placeholder="Kode pesanan atau nama..."
                       class="w-full px-3 py-1.5 bg-surface-2 border border-line rounded-lg text-xs text-teks placeholder-teks-redup focus:outline-none focus:border-emas transition-colors">
            </div>

            <!-- Filter Status -->
            <div>
                <label class="block text-[11px] font-medium text-teks-redup mb-1">Status Pesanan</label>
                <select name="status"
                        class="w-full px-3 py-1.5 bg-surface-2 border border-line rounded-lg text-xs text-teks focus:outline-none focus:border-emas transition-colors">
                    <option value="">Semua Status</option>
                    <option value="menunggu_bayar" {{ ($status === 'menunggu_bayar') ? 'selected' : '' }}>Menunggu Bayar</option>
                    <option value="dikemas" {{ ($status === 'dikemas') ? 'selected' : '' }}>Dikemas</option>
                    <option value="dikirim" {{ ($status === 'dikirim') ? 'selected' : '' }}>Dikirim</option>
                    <option value="selesai" {{ ($status === 'selesai') ? 'selected' : '' }}>Selesai</option>
                    <option value="dibatalkan" {{ ($status === 'dibatalkan') ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>

            <!-- Tombol Filter -->
            <div class="flex items-end space-x-2">
                <button type="submit"
                        class="flex-1 py-1.5 bg-emas text-bg text-xs font-semibold rounded-lg hover:bg-[#c2963d] transition-all">
                    Terapkan Filter
                </button>
                @if ($search || $status)
                    <a href="{{ route('admin.pesanan.index') }}"
                       class="px-3 py-1.5 bg-surface-2 text-teks-redup hover:text-teks text-xs rounded-lg border border-line transition-all">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Transaksi Pesanan -->
    <div class="bg-surface border border-line rounded-xl overflow-hidden shadow">
        @if ($orders->isEmpty())
            <div class="p-12 text-center text-teks-redup text-sm">
                Tidak ada data pesanan yang sesuai dengan filter.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-surface-2/60 text-teks-redup border-b border-line text-[11px] uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4 font-semibold">Kode & Waktu</th>
                            <th class="py-3 px-4 font-semibold">Penerima & Alamat</th>
                            <th class="py-3 px-4 font-semibold">Zona Kirim</th>
                            <th class="py-3 px-4 font-semibold text-right">Subsidi Ongkir</th>
                            <th class="py-3 px-4 font-semibold text-right">Total Transaksi</th>
                            <th class="py-3 px-4 font-semibold text-center">Status</th>
                            <th class="py-3 px-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line/60 text-teks">
                        @foreach ($orders as $order)
                            <tr class="hover:bg-surface-2/40 transition-colors">
                                <!-- Kode & Waktu -->
                                <td class="py-3.5 px-4 font-mono">
                                    <div class="font-bold text-emas text-sm">{{ $order->kode }}</div>
                                    <div class="text-[11px] text-teks-redup">{{ $order->created_at->format('d M Y, H:i') }} WIB</div>
                                </td>

                                <!-- Penerima & Kontak -->
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-teks">{{ $order->nama_penerima }}</div>
                                    <div class="text-[11px] text-teks-redup font-mono">{{ $order->telepon }}</div>
                                    <div class="text-[11px] text-teks-redup truncate max-w-xs">{{ $order->alamat }}</div>
                                </td>

                                <!-- Zona Kirim -->
                                <td class="py-3.5 px-4">
                                    <span class="inline-block px-2 py-0.5 rounded bg-surface-2 border border-line text-[11px] text-teks font-medium">
                                        {{ $order->zona_kirim }}
                                    </span>
                                </td>

                                <!-- Subsidi Ongkir -->
                                <td class="py-3.5 px-4 text-right font-mono font-medium text-emerald-400">
                                    Rp{{ number_format($order->subsidi_ongkir, 0, ',', '.') }}
                                    <div class="text-[10px] text-teks-redup">Ongkir: Rp{{ number_format($order->ongkir, 0, ',', '.') }}</div>
                                </td>

                                <!-- Total Transaksi -->
                                <td class="py-3.5 px-4 text-right font-mono font-bold text-teks">
                                    Rp{{ number_format($order->total, 0, ',', '.') }}
                                </td>

                                <!-- Status Pesanan -->
                                <td class="py-3.5 px-4 text-center">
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
                                    <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $badgeClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <!-- Aksi Lihat Detail -->
                                <td class="py-3.5 px-4 text-right">
                                    <a href="{{ route('admin.pesanan.show', $order->id) }}"
                                       class="px-2.5 py-1.5 rounded-lg bg-surface-2 hover:bg-line border border-line text-xs text-teks font-medium transition-colors">
                                        Rincian &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginasi -->
            @if ($orders->hasPages())
                <div class="p-4 border-t border-line bg-surface-2/30">
                    {{ $orders->links() }}
                </div>
            @endif
        @endif
    </div>
</x-layouts.dashboard>
