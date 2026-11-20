<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Berhasil — {{ config('daerah.nama_platform', 'Pesona Jogja') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0F0D0C] text-[#F1E8D8] font-sans min-h-screen flex flex-col justify-between p-4 sm:p-6 selection:bg-emas selection:text-[#0F0D0C]">

    <div class="max-w-md w-full mx-auto my-auto py-8 text-center">
        <!-- Icon Berhasil -->
        <div class="w-20 h-20 mx-auto mb-5 rounded-full bg-emerald-950/90 border-2 border-emerald-500 flex items-center justify-center text-emerald-400 shadow-xl shadow-emerald-950/50 animate-bounce">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <h1 class="text-2xl font-serif font-bold text-emas tracking-wide mb-2">
            Pembayaran Berhasil!
        </h1>
        <p class="text-xs text-teks-redup max-w-xs mx-auto mb-6">
            Terima kasih! Pembayaran untuk pesanan <strong class="text-teks font-mono">{{ $order->kode }}</strong> telah kami terima.
        </p>

        <!-- Kartu Rincian Sukses -->
        <div class="bg-surface border border-line rounded-2xl p-5 shadow-xl text-left text-xs space-y-3 mb-6">
            <div class="flex justify-between py-1.5 border-b border-line/50">
                <span class="text-teks-redup">Nomor Pesanan</span>
                <span class="font-mono font-bold text-emas">{{ $order->kode }}</span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-line/50">
                <span class="text-teks-redup">Total Terbayar</span>
                <span class="font-mono font-bold text-teks">Rp{{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-line/50">
                <span class="text-teks-redup">Waktu Konfirmasi</span>
                <span class="font-mono text-emerald-400">{{ now()->format('d M Y, H:i:s') }} WIB</span>
            </div>
            <div class="flex justify-between py-1.5">
                <span class="text-teks-redup">Status Terkini</span>
                <span class="px-2 py-0.5 rounded bg-sky-950/60 text-sky-300 border border-sky-800/40 text-[10px] font-semibold uppercase">
                    Dikemas
                </span>
            </div>
        </div>

        <div class="p-4 rounded-xl bg-surface-2 border border-line text-xs text-teks-redup leading-relaxed mb-6">
            <span class="text-emas font-semibold block mb-1">Periksa Layar Laptop Anda:</span>
            Layar pesanan di laptop Anda kini telah mendeteksi pembayaran ini secara otomatis dan memperbarui status pesanan menjadi <strong>Dikemas</strong>.
        </div>

        <div class="text-[11px] text-teks-redup">
            &copy; {{ date('Y') }} {{ config('daerah.nama_platform') }} &bull; Kemitraan {{ config('daerah.dinas') }}
        </div>
    </div>

</body>
</html>
