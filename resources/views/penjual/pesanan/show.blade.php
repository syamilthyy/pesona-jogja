<x-layouts.dashboard :title="'Rincian Pesanan ' . $order->kode">
    <div class="max-w-5xl mx-auto space-y-6">
        <!-- Breadcrumbs & Tombol Kembali -->
        <div class="flex items-center justify-between pb-4 border-b border-line">
            <a href="{{ route('penjual.pesanan.index') }}" class="text-xs text-teks-redup hover:text-emas inline-flex items-center space-x-1.5 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Daftar Pesanan</span>
            </a>
            <span class="text-xs text-teks-redup font-mono">
                ID Pesanan: #{{ $order->id }}
            </span>
        </div>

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
                'dikirim' => 'Dalam Pengiriman',
                'selesai' => 'Pesanan Selesai',
                'dibatalkan' => 'Dibatalkan',
                default => ucfirst($order->status),
            };
        @endphp

        <!-- Kartu Status & Aksi Pembaruan -->
        <div class="bg-surface border border-line rounded-xl p-5 sm:p-7 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-line pb-5 mb-5">
                <div>
                    <span class="text-xs text-teks-redup uppercase tracking-wider block mb-1">Status Pesanan Saat Ini</span>
                    <div class="flex items-center space-x-3">
                        <span class="px-3 py-1 rounded-full text-xs sm:text-sm font-semibold border {{ $statusBadge }}">
                            {{ $statusLabel }}
                        </span>
                        <span class="text-xs text-teks-redup font-mono">
                            {{ $order->kode }}
                        </span>
                    </div>
                </div>

                <!-- Formulir Aksi Perubahan Status -->
                <div class="flex items-center">
                    @if ($order->status === 'dikemas')
                        <form method="POST" action="{{ route('penjual.pesanan.update-status', $order->id) }}" onsubmit="return confirm('Kirim pesanan ini sekarang? Status akan diubah menjadi Dikirim.');">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="dikirim">
                            <button type="submit"
                                    class="px-5 py-2.5 rounded-lg bg-emas hover:bg-emas/90 text-bg text-xs sm:text-sm font-semibold transition-colors cursor-pointer flex items-center space-x-2 shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                <span>Kirim Pesanan (Ubah ke Dikirim)</span>
                            </button>
                        </form>
                    @elseif ($order->status === 'dikirim')
                        <form method="POST" action="{{ route('penjual.pesanan.update-status', $order->id) }}" onsubmit="return confirm('Selesaikan pesanan ini? Status akan diubah menjadi Selesai.');">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="selesai">
                            <button type="submit"
                                    class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs sm:text-sm font-semibold transition-colors cursor-pointer flex items-center space-x-2 shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Tandai Selesai (Diterima Pembeli)</span>
                            </button>
                        </form>
                    @elseif ($order->status === 'menunggu_bayar')
                        <div class="px-3.5 py-2 rounded-lg bg-amber-950/40 border border-amber-600/30 text-amber-200 text-xs">
                            Menunggu konfirmasi pembayaran dari pembeli
                        </div>
                    @elseif ($order->status === 'selesai')
                        <div class="px-3.5 py-2 rounded-lg bg-emerald-950/40 border border-emerald-600/30 text-emerald-200 text-xs flex items-center space-x-1.5">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Pesanan ini telah tuntas</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tahapan Alur Pesanan (Progress Steps) -->
            <div class="grid grid-cols-4 gap-2 pt-2 text-center text-xs">
                <!-- Step 1 -->
                <div class="p-2.5 rounded-lg {{ $order->status !== 'dibatalkan' ? 'bg-surface-2 border border-line text-teks font-medium' : 'opacity-40' }}">
                    <div class="text-[10px] text-teks-redup">Tahap 1</div>
                    <div class="mt-0.5">Menunggu Bayar</div>
                </div>
                <!-- Step 2 -->
                <div class="p-2.5 rounded-lg {{ in_array($order->status, ['dikemas', 'dikirim', 'selesai']) ? 'bg-sky-950/40 border border-sky-600/40 text-sky-200 font-medium' : 'bg-surface-2/40 text-teks-redup' }}">
                    <div class="text-[10px] {{ in_array($order->status, ['dikemas', 'dikirim', 'selesai']) ? 'text-sky-300' : 'text-teks-redup' }}">Tahap 2</div>
                    <div class="mt-0.5">Dikemas Penjual</div>
                </div>
                <!-- Step 3 -->
                <div class="p-2.5 rounded-lg {{ in_array($order->status, ['dikirim', 'selesai']) ? 'bg-purple-950/40 border border-purple-600/40 text-purple-200 font-medium' : 'bg-surface-2/40 text-teks-redup' }}">
                    <div class="text-[10px] {{ in_array($order->status, ['dikirim', 'selesai']) ? 'text-purple-300' : 'text-teks-redup' }}">Tahap 3</div>
                    <div class="mt-0.5">Dalam Pengiriman</div>
                </div>
                <!-- Step 4 -->
                <div class="p-2.5 rounded-lg {{ $order->status === 'selesai' ? 'bg-emerald-950/40 border border-emerald-600/40 text-emerald-200 font-medium' : 'bg-surface-2/40 text-teks-redup' }}">
                    <div class="text-[10px] {{ $order->status === 'selesai' ? 'text-emerald-300' : 'text-teks-redup' }}">Tahap 4</div>
                    <div class="mt-0.5">Selesai</div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Informasi Tujuan Pengiriman (1 Kolom) -->
            <div class="bg-surface border border-line rounded-xl p-5 sm:p-6 shadow-sm space-y-4">
                <h2 class="text-sm font-semibold text-teks uppercase tracking-wider border-b border-line pb-2.5">
                    Informasi Pembeli & Pengiriman
                </h2>

                <div>
                    <span class="text-[11px] text-teks-redup block">Nama Penerima</span>
                    <span class="text-sm font-medium text-teks">{{ $order->nama_penerima }}</span>
                </div>

                <div>
                    <span class="text-[11px] text-teks-redup block">Nomor Telepon / WhatsApp</span>
                    <span class="text-sm font-medium text-teks">{{ $order->telepon }}</span>
                </div>

                <div>
                    <span class="text-[11px] text-teks-redup block">Zona Pengiriman</span>
                    <span class="text-sm font-medium text-emas">{{ $order->zona_kirim }}</span>
                </div>

                <div>
                    <span class="text-[11px] text-teks-redup block">Alamat Tujuan</span>
                    <p class="text-xs sm:text-sm text-teks leading-relaxed mt-0.5">
                        {{ $order->alamat }}
                    </p>
                </div>

                <div class="pt-2 border-t border-line text-xs text-teks-redup space-y-1">
                    <div>Waktu Pesan: <strong>{{ $order->created_at->format('d M Y, H:i') }} WIB</strong></div>
                    @if ($order->dibayar_pada)
                        <div>Waktu Bayar: <strong>{{ $order->dibayar_pada->format('d M Y, H:i') }} WIB</strong></div>
                    @endif
                </div>
            </div>

            <!-- Rincian Produk Toko Anda (2 Kolom) -->
            <div class="md:col-span-2 bg-surface border border-line rounded-xl p-5 sm:p-6 shadow-sm space-y-4">
                <h2 class="text-sm font-semibold text-teks uppercase tracking-wider border-b border-line pb-2.5">
                    Item Produk Toko Anda ({{ $umkm->nama_usaha }})
                </h2>

                <div class="divide-y divide-line">
                    @foreach ($umkmItems as $item)
                        <div class="py-3 flex items-center justify-between text-xs sm:text-sm">
                            <div>
                                <span class="font-medium text-teks block">{{ $item->nama_produk }}</span>
                                <span class="text-xs text-teks-redup">
                                    {{ $item->qty }} item &times; @rupiah($item->harga)
                                </span>
                            </div>
                            <div class="text-right font-mono font-medium text-emas">
                                @rupiah($item->harga * $item->qty)
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Ringkasan Nilai Item UMKM -->
                <div class="pt-4 border-t border-line space-y-2 text-xs sm:text-sm">
                    <div class="flex justify-between text-teks-redup">
                        <span>Subtotal Item Toko Anda:</span>
                        <span class="font-mono text-teks font-semibold">@rupiah($umkmSubtotal)</span>
                    </div>
                    <div class="flex justify-between text-teks-redup text-xs">
                        <span>Total Keseluruhan Invoice (termasuk ongkir bersubsidi):</span>
                        <span class="font-mono text-emas">@rupiah($order->total)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
