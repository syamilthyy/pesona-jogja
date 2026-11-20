<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembayaran QRIS — {{ config('daerah.nama_platform', 'Pesona Jogja') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0F0D0C] text-[#F1E8D8] font-sans min-h-screen flex flex-col justify-between p-4 sm:p-6 selection:bg-emas selection:text-[#0F0D0C]">

    <div class="max-w-md w-full mx-auto my-auto py-6">
        <!-- Logo & Header Branding QRIS B2G2C -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-surface-2 border border-line text-xs mb-3">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                <span class="text-teks-redup font-mono">Simulasi QRIS Lintas Perangkat</span>
            </div>
            <h1 class="text-2xl font-serif font-bold text-emas tracking-wide">
                {{ config('daerah.nama_platform', 'Pesona Jogja') }}
            </h1>
            <p class="text-xs text-teks-redup mt-1">
                Kemitraan Pemda {{ config('daerah.daerah') }} & {{ config('daerah.sponsor', 'Bank BPD DIY') }}
            </p>
        </div>

        <!-- Kartu Tagihan -->
        <div class="bg-surface border border-line rounded-2xl p-6 shadow-2xl relative overflow-hidden">
            <!-- Badge Header -->
            <div class="flex items-center justify-between border-b border-line pb-4 mb-4">
                <div>
                    <span class="text-[11px] text-teks-redup uppercase tracking-wider block">Nomor Pesanan</span>
                    <span class="text-sm font-mono font-bold text-emas">{{ $order->kode }}</span>
                </div>
                <div class="text-right">
                    <span class="text-[11px] text-teks-redup uppercase tracking-wider block">Penerima</span>
                    <span class="text-xs font-semibold text-teks">{{ $order->nama_penerima }}</span>
                </div>
            </div>

            <!-- Total Nominal Tagihan -->
            <div class="text-center py-4 bg-surface-2 rounded-xl border border-line mb-5">
                <span class="text-xs text-teks-redup block mb-1">Total Nominal Pembayaran</span>
                <span class="text-3xl font-mono font-bold text-emas">
                    Rp{{ number_format($order->total, 0, ',', '.') }}
                </span>
                <span class="block text-[11px] text-emerald-400 mt-1">
                    Termasuk Subsidi Ongkir Rp{{ number_format($order->subsidi_ongkir, 0, ',', '.') }}
                </span>
            </div>

            @if ($order->status === 'menunggu_bayar' && !$order->isExpired())
                <!-- Rincian Pesanan Singkat -->
                <div class="space-y-2 mb-6 text-xs border-b border-line pb-4">
                    <div class="flex justify-between text-teks-redup">
                        <span>Jumlah Produk</span>
                        <span class="text-teks font-mono">{{ $order->items->sum('qty') }} item</span>
                    </div>
                    <div class="flex justify-between text-teks-redup">
                        <span>Zona Pengiriman</span>
                        <span class="text-teks">{{ $order->zona_kirim }}</span>
                    </div>
                    @if ($order->batas_bayar_pada)
                        <div class="flex justify-between text-teks-redup">
                            <span>Batas Bayar</span>
                            <span class="text-amber-400 font-mono text-[11px]">
                                {{ $order->batas_bayar_pada->format('d M Y, H:i') }} WIB
                            </span>
                        </div>
                    @endif
                </div>

                <!-- Formulir Tombol Konfirmasi Bayar di Layar HP -->
                <form method="POST" action="{{ route('qris.bayar.post', ['kode' => $order->kode, 'token' => $order->payment_token]) }}">
                    @csrf
                    <button type="submit"
                            class="w-full py-3.5 px-4 bg-emas hover:bg-[#c2963d] text-bg font-bold text-sm rounded-xl shadow-lg transition-all transform active:scale-95 flex items-center justify-center space-x-2 cursor-pointer">
                        <svg class="w-5 h-5 text-bg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Konfirmasi Bayar Sekarang</span>
                    </button>
                </form>

                <p class="text-[11px] text-center text-teks-redup mt-4 leading-relaxed">
                    Setelah Anda menekan tombol di atas, status pesanan pada layar laptop Anda akan otomatis terdeteksi lunas secara langsung (real-time).
                </p>

            @elseif ($order->status === 'dikemas' || $order->status === 'dikirim' || $order->status === 'selesai')
                <!-- Status Sudah Lunas -->
                <div class="text-center py-6">
                    <div class="w-14 h-14 mx-auto mb-3 rounded-full bg-emerald-950/80 border border-emerald-500/50 flex items-center justify-center text-emerald-400">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h2 class="text-base font-bold text-emerald-400">Pembayaran Berhasil / Lunas</h2>
                    <p class="text-xs text-teks-redup mt-1">
                        Pesanan ini telah dikonfirmasi dan saat ini berstatus <strong class="text-teks uppercase">{{ $order->status }}</strong>.
                    </p>
                </div>
            @else
                <!-- Status Dibatalkan / Kedaluwarsa -->
                <div class="text-center py-6">
                    <div class="w-14 h-14 mx-auto mb-3 rounded-full bg-rose-950/80 border border-rose-500/50 flex items-center justify-center text-rose-400">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <h2 class="text-base font-bold text-rose-400">Tagihan Tidak Berlaku</h2>
                    <p class="text-xs text-teks-redup mt-1">
                        {{ $order->alasan_batal ?? 'Pesanan telah dibatalkan atau melewati batas waktu pembayaran.' }}
                    </p>
                </div>
            @endif
        </div>

        <div class="text-center text-xs text-teks-redup mt-6">
            &copy; {{ date('Y') }} {{ config('daerah.nama_platform') }} &bull; Sistem Pembayaran QRIS B2G2C
        </div>
    </div>

</body>
</html>
