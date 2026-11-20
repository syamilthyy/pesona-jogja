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
                        <span class="text-xs text-teks-redup font-mono font-bold text-emas">
                            {{ $order->kode }}
                        </span>
                    </div>
                </div>

                <!-- Formulir Aksi Perubahan Status -->
                <div class="flex flex-wrap items-center gap-2">
                    @if ($order->status === 'dikemas')
                        <button type="button"
                                onclick="document.getElementById('modalInputResi').classList.remove('hidden')"
                                class="px-4 py-2.5 rounded-lg bg-emas hover:bg-[#c2963d] text-bg text-xs sm:text-sm font-semibold transition-colors cursor-pointer flex items-center space-x-2 shadow-sm">
                            <svg class="w-4 h-4 text-bg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            <span>Input Resi & Kirim Pesanan</span>
                        </button>

                        <button type="button"
                                onclick="document.getElementById('modalBatalPenjual').classList.remove('hidden')"
                                class="px-3 py-2 rounded-lg bg-surface-2 hover:bg-line border border-line text-rose-400 text-xs transition-colors cursor-pointer">
                            Batalkan
                        </button>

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
                        <div class="flex items-center space-x-2">
                            <span class="px-3 py-2 rounded-lg bg-amber-950/40 border border-amber-600/30 text-amber-200 text-xs">
                                Menunggu konfirmasi pembayaran QRIS pembeli
                            </span>
                            <button type="button"
                                    onclick="document.getElementById('modalBatalPenjual').classList.remove('hidden')"
                                    class="px-3 py-2 rounded-lg bg-surface-2 hover:bg-line border border-line text-rose-400 text-xs transition-colors cursor-pointer">
                                Batalkan
                            </button>
                        </div>

                    @elseif ($order->status === 'selesai')
                        <div class="px-3.5 py-2 rounded-lg bg-emerald-950/40 border border-emerald-600/30 text-emerald-200 text-xs flex items-center space-x-1.5">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Pesanan ini telah selesai dan tuntas diterima</span>
                        </div>

                    @elseif ($order->status === 'dibatalkan')
                        <div class="px-3.5 py-2 rounded-lg bg-rose-950/40 border border-rose-600/30 text-rose-200 text-xs">
                            Pesanan Dibatalkan: {{ $order->alasan_batal ?? '-' }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tampilan Kurir & Resi jika sudah dikirim -->
            @if ($order->kurir && $order->no_resi)
                <div class="p-4 rounded-xl bg-surface-2 border border-line flex items-center justify-between text-xs mb-4">
                    <div>
                        <span class="text-teks-redup block text-[11px]">Ekspedisi Pengiriman:</span>
                        <span class="font-bold text-teks text-sm">{{ $order->kurir }}</span>
                    </div>
                    <div class="text-right">
                        <span class="text-teks-redup block text-[11px]">Nomor Resi:</span>
                        <span class="font-mono font-bold text-indigo-300 text-sm">{{ $order->no_resi }}</span>
                    </div>
                </div>
            @endif

            <!-- Tahapan Alur Pesanan (Progress Steps) -->
            <div class="grid grid-cols-4 gap-2 pt-2 text-center text-xs">
                <!-- Step 1 -->
                <div class="p-2.5 rounded-lg {{ $order->status !== 'dibatalkan' ? 'bg-surface-2 border border-line text-teks font-medium' : 'opacity-40' }}">
                    <div class="text-[10px] text-teks-redup">Tahap 1</div>
                    <div class="mt-0.5">Menunggu Bayar</div>
                </div>
                <!-- Step 2 -->
                <div class="p-2.5 rounded-lg {{ in_array($order->status, ['dikemas', 'dikirim', 'selesai']) ? 'bg-surface-2 border border-line text-teks font-medium' : 'opacity-40' }}">
                    <div class="text-[10px] text-teks-redup">Tahap 2</div>
                    <div class="mt-0.5">Dikemas</div>
                </div>
                <!-- Step 3 -->
                <div class="p-2.5 rounded-lg {{ in_array($order->status, ['dikirim', 'selesai']) ? 'bg-surface-2 border border-line text-teks font-medium' : 'opacity-40' }}">
                    <div class="text-[10px] text-teks-redup">Tahap 3</div>
                    <div class="mt-0.5">Dikirim</div>
                </div>
                <!-- Step 4 -->
                <div class="p-2.5 rounded-lg {{ $order->status === 'selesai' ? 'bg-emerald-950/60 border border-emerald-600/40 text-emerald-300 font-semibold' : 'opacity-40' }}">
                    <div class="text-[10px] text-teks-redup">Tahap 4</div>
                    <div class="mt-0.5">Selesai</div>
                </div>
            </div>
        </div>

        <!-- Rincian Pesanan (Produk & Penerima) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Kolom Produk Toko Saya (2 kolom) -->
            <div class="lg:col-span-2 bg-surface border border-line rounded-xl p-6 shadow-sm space-y-4">
                <h2 class="text-sm font-semibold text-emas uppercase tracking-wider pb-3 border-b border-line flex items-center justify-between">
                    <span>Produk Toko Anda dalam Pesanan Ini</span>
                    <span class="text-xs text-teks-redup font-normal font-sans">{{ $umkmItems->count() }} Produk</span>
                </h2>

                <div class="divide-y divide-line/40 text-xs">
                    @foreach ($umkmItems as $item)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <span class="font-bold text-teks text-sm block">{{ $item->nama_produk }}</span>
                                <span class="text-[11px] text-teks-redup">
                                    {{ $item->qty }} unit &times; Rp{{ number_format($item->harga, 0, ',', '.') }}
                                </span>
                            </div>
                            <span class="font-mono font-bold text-emas text-sm">
                                Rp{{ number_format($item->harga * $item->qty, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="pt-3 border-t border-line flex justify-between items-center text-xs">
                    <span class="font-medium text-teks">Subtotal Produk Toko:</span>
                    <span class="font-mono font-bold text-emas text-sm">Rp{{ number_format($umkmSubtotal, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Kolom Penerima & Pengiriman (1 kolom) -->
            <div class="bg-surface border border-line rounded-xl p-6 shadow-sm space-y-3 text-xs">
                <h2 class="text-sm font-semibold text-emas uppercase tracking-wider pb-3 border-b border-line">
                    Tujuan Pengiriman
                </h2>
                <div>
                    <span class="text-teks-redup block">Nama Penerima</span>
                    <span class="font-bold text-teks text-sm">{{ $order->nama_penerima }}</span>
                </div>
                <div>
                    <span class="text-teks-redup block">Nomor Telepon</span>
                    <span class="font-mono text-teks">{{ $order->telepon }}</span>
                </div>
                <div>
                    <span class="text-teks-redup block">Zona Pengiriman</span>
                    <span class="font-medium text-emas">{{ $order->zona_kirim }}</span>
                </div>
                <div>
                    <span class="text-teks-redup block">Alamat Pengiriman</span>
                    <p class="text-teks leading-relaxed mt-0.5">{{ $order->alamat }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Input Resi & Kirim Pesanan -->
    <div id="modalInputResi" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm hidden">
        <div class="bg-surface border border-line rounded-2xl max-w-md w-full p-6 shadow-2xl text-xs relative">
            <div class="flex items-center justify-between border-b border-line pb-3 mb-4">
                <h3 class="text-sm font-serif font-bold text-emas">Kirim Pesanan & Input Resi</h3>
                <button type="button" onclick="document.getElementById('modalInputResi').classList.add('hidden')"
                        class="text-teks-redup hover:text-teks text-lg leading-none">&times;</button>
            </div>

            <form method="POST" action="{{ route('penjual.pesanan.update-status', $order->id) }}" class="space-y-4">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="dikirim">

                <div>
                    <label class="block font-medium text-teks mb-1">Nama Ekspedisi / Kurir <span class="text-rose-400">*</span></label>
                    <input type="text" name="kurir" placeholder="JNE / J&T / SiCepat / Pos Indonesia" required
                           class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-teks focus:border-emas">
                </div>

                <div>
                    <label class="block font-medium text-teks mb-1">Nomor Resi Pengiriman <span class="text-rose-400">*</span></label>
                    <input type="text" name="no_resi" placeholder="Nomor resi resmi ekspedisi" required minlength="5"
                           class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-teks font-mono focus:border-emas">
                </div>

                <p class="text-[11px] text-teks-redup leading-relaxed">
                    Nomor resi ini akan langsung dapat dilihat oleh pembeli dan admin dinas untuk melacak proses distribusi produk oleh-oleh daerah.
                </p>

                <div class="flex justify-end space-x-2 pt-2 border-t border-line">
                    <button type="button" onclick="document.getElementById('modalInputResi').classList.add('hidden')"
                            class="px-3.5 py-2 bg-surface-2 text-teks rounded-lg border border-line">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-emas hover:bg-[#c2963d] text-bg font-bold rounded-lg shadow">
                        Kirim Pesanan Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Batalkan Pesanan oleh Penjual -->
    <div id="modalBatalPenjual" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm hidden">
        <div class="bg-surface border border-line rounded-2xl max-w-md w-full p-6 shadow-2xl text-xs relative">
            <div class="flex items-center justify-between border-b border-line pb-3 mb-4">
                <h3 class="text-sm font-serif font-bold text-rose-400">Batalkan Pesanan Ini</h3>
                <button type="button" onclick="document.getElementById('modalBatalPenjual').classList.add('hidden')"
                        class="text-teks-redup hover:text-teks text-lg leading-none">&times;</button>
            </div>

            <form method="POST" action="{{ route('penjual.pesanan.batal', $order->id) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block font-medium text-teks mb-1">Alasan Pembatalan <span class="text-rose-400">*</span></label>
                    <select name="alasan" required class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-teks focus:border-emas">
                        <option value="">Pilih alasan pembatalan...</option>
                        <option value="Stok produk fisik rusak / tidak layak kirim">Stok produk fisik rusak / tidak layak kirim</option>
                        <option value="Kendala produksi mendadak di workshop">Kendala produksi mendadak di workshop</option>
                        <option value="Toko sedang tutup operasional sementara">Toko sedang tutup operasional sementara</option>
                        <option value="Permintaan pembatalan dari pembeli">Permintaan pembatalan dari pembeli</option>
                    </select>
                </div>

                <p class="text-[11px] text-teks-redup leading-relaxed">
                    Setelah dibatalkan, status transaksi akan ditandai dibatalkan dan seluruh stok produk toko Anda akan dikembalikan otomatis.
                </p>

                <div class="flex justify-end space-x-2 pt-2 border-t border-line">
                    <button type="button" onclick="document.getElementById('modalBatalPenjual').classList.add('hidden')"
                            class="px-3.5 py-2 bg-surface-2 text-teks rounded-lg border border-line">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-rose-600 hover:bg-rose-500 text-white font-bold rounded-lg shadow">
                        Konfirmasi Pembatalan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.dashboard>
