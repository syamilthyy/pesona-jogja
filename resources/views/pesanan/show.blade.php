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

            @if(session('error'))
                <div class="mb-6 p-4 rounded-xl bg-rose-950/60 border border-rose-800/60 text-rose-300 text-xs sm:text-sm flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span>{{ session('error') }}</span>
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

            <div class="bg-surface rounded-2xl border border-line p-5 sm:p-6 mb-6 shadow">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-line">
                    <div>
                        <span class="text-xs text-teks-redup block mb-1">Kode Pesanan</span>
                        <div class="flex items-center space-x-3">
                            <h1 class="text-xl sm:text-2xl font-mono font-bold text-emas tracking-wider">
                                {{ $order->kode }}
                            </h1>
                            <span id="badge-status-pesanan" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $statusBadge['class'] }}">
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
                        @if($order->selesai_pada)
                            <div class="text-emerald-400 font-medium">
                                Selesai Pada: {{ $order->selesai_pada->format('d M Y, H:i') }} WIB
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Bagian Pembayaran QRIS Lintas Perangkat & Countdown Timer (Jika Menunggu Bayar) -->
                @if($order->status === 'menunggu_bayar')
                    <div id="section-qris-pembayaran" class="mt-6 p-6 rounded-2xl bg-surface-2 border border-emas/50 shadow-xl">
                        
                        <!-- Baris Atas: Hitung Mundur 24 Jam & Info Sponsor -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-line/60">
                            <div>
                                <span class="text-xs text-teks-redup block">Batas Waktu Pembayaran (1x24 Jam)</span>
                                <div class="flex items-center space-x-2 mt-1">
                                    <svg class="w-4 h-4 text-amber-400 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span id="countdown-timer" class="font-mono text-base font-bold text-amber-400">
                                        Memuat hitung mundur...
                                    </span>
                                </div>
                            </div>
                            <div class="text-left sm:text-right">
                                <span class="text-[11px] text-teks-redup block">Metode Pembayaran Resmi</span>
                                <span class="text-xs font-semibold text-emas">QRIS B2G2C &bull; {{ config('daerah.sponsor', 'Bank BPD DIY') }}</span>
                            </div>
                        </div>

                        <!-- Konten QRIS: Kiri QR Code Tetap, Kanan Panduan & Tombol (flex-1 min-w-0) -->
                        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6 pt-6">
                            
                            <!-- Kolom QR Code Ukuran Tetap -->
                            <div class="flex flex-col items-center shrink-0">
                                <div class="w-44 h-44 shrink-0 bg-white p-2.5 rounded-xl shadow-lg border-2 border-emas/40 flex items-center justify-center">
                                    <canvas id="qris-canvas"
                                            data-qr-url="{{ $qrisUrl }}"
                                            class="w-full h-full block rounded-lg"></canvas>
                                </div>
                                <span class="mt-2 text-[11px] font-mono text-teks-redup text-center">Scan via Mobile Banking / E-Wallet</span>
                            </div>

                            <!-- Kolom Panduan & Aksi (flex-1 min-w-0) -->
                            <div class="flex-1 min-w-0 space-y-4 w-full">
                                <div>
                                    <h3 class="text-base font-serif font-bold text-emas mb-1 flex items-center">
                                        <svg class="w-5 h-5 mr-1.5 text-emas shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                        <span>Pindai QR dengan Kamera HP Anda</span>
                                    </h3>
                                    <p class="text-xs text-teks-redup leading-relaxed">
                                        Buka kamera HP atau aplikasi scanner QR Anda untuk membuka halaman konfirmasi pembayaran instan. <em>Pastikan HP dan laptop Anda berada dalam jaringan Wi-Fi lokal yang sama.</em>
                                    </p>
                                </div>

                                <div class="p-3.5 rounded-xl bg-[#0F0D0C] border border-line text-xs space-y-1 font-mono">
                                    <div class="flex justify-between items-center text-teks-redup">
                                        <span class="shrink-0">Total Tagihan:</span>
                                        <span class="font-bold text-emas text-sm">Rp{{ number_format($order->total, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="text-[10px] text-emerald-400">
                                        Subsidi Pemda: Rp{{ number_format($order->subsidi_ongkir, 0, ',', '.') }}
                                    </div>
                                </div>

                                <!-- Aksi Pilihan -->
                                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 pt-1">
                                    <a href="{{ $qrisUrl }}"
                                       target="_blank"
                                       class="flex-1 min-w-0 py-2.5 px-4 bg-emas hover:bg-[#c2963d] text-bg font-bold text-xs rounded-xl shadow transition-all text-center flex items-center justify-center space-x-1.5 whitespace-nowrap">
                                        <svg class="w-4 h-4 text-bg shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                        <span>Buka Halaman Simulasi Bayar</span>
                                    </a>

                                    <form action="{{ route('pesanan.bayar', $order->kode) }}" method="POST" class="shrink-0">
                                        @csrf
                                        <button type="submit"
                                                class="w-full sm:w-auto py-2.5 px-4 bg-surface hover:bg-line text-teks text-xs font-semibold rounded-xl border border-line transition-all whitespace-nowrap">
                                            Bayar (Simulasi Cepat)
                                        </button>
                                    </form>
                                </div>

                                <div class="flex items-center justify-between text-[11px] text-teks-redup pt-1">
                                    <span class="flex items-center">
                                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping mr-1.5 shrink-0"></span>
                                        Deteksi lunas otomatis aktif...
                                    </span>
                                    <button type="button"
                                            onclick="document.getElementById('modalBatalPembeli').classList.remove('hidden')"
                                            class="text-rose-400 hover:underline">
                                        Batalkan Pesanan
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                @endif

                <!-- Informasi Resi & Kurir Pengiriman jika Dikirim / Selesai -->
                @if($order->kurir && $order->no_resi)
                    <div class="mt-5 p-4 rounded-xl bg-surface-2 border border-indigo-900/60 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs">
                        <div class="flex items-center space-x-3">
                            <div class="w-9 h-9 rounded-lg bg-indigo-950/80 border border-indigo-700/60 flex items-center justify-center text-indigo-400 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <span class="text-teks-redup block text-[11px]">Informasi Pengiriman Kurir:</span>
                                <div class="font-bold text-teks text-sm">
                                    {{ $order->kurir }} &bull; <span class="font-mono text-indigo-300">{{ $order->no_resi }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Konfirmasi Diterima Pembeli (Jika status dikirim) -->
                        @if($order->status === 'dikirim')
                            <form action="{{ route('pesanan.terima', $order->kode) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        onclick="return confirm('Apakah Anda yakin paket telah sampai dan diterima dengan baik?')"
                                        class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs rounded-xl shadow transition-all cursor-pointer">
                                    Pesanan Diterima
                                </button>
                            </form>
                        @endif
                    </div>
                @endif

                <!-- Keterangan jika Dibatalkan -->
                @if($order->status === 'dibatalkan')
                    <div class="mt-5 p-4 rounded-xl bg-rose-950/50 border border-rose-800/50 text-xs">
                        <div class="font-bold text-rose-300 mb-0.5">Pesanan Ini Telah Dibatalkan</div>
                        <div class="text-rose-200/90 leading-relaxed">
                            Alasan: {{ $order->alasan_batal ?? 'Dibatalkan oleh sistem atau pengguna.' }}
                            @if($order->dibatalkan_pada)
                                <span class="text-[11px] block mt-1 text-teks-redup font-mono">
                                    Waktu Pembatalan: {{ $order->dibatalkan_pada->format('d M Y, H:i') }} WIB &bull; Stok produk telah dikembalikan ke katalog.
                                </span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <!-- Grid 2 Kolom: Informasi Pengiriman & Rincian Pembayaran (grid-cols-1 md:grid-cols-2 gap-6) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Data Penerima -->
                <div class="bg-surface rounded-2xl border border-line p-5 sm:p-6 text-xs space-y-3.5 shadow">
                    <h2 class="text-xs font-semibold text-emas uppercase tracking-wider pb-2 border-b border-line flex items-center space-x-1.5">
                        <svg class="w-4 h-4 text-emas shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Tujuan Pengiriman</span>
                    </h2>
                    <div class="space-y-2.5">
                        <div class="flex justify-between items-center py-1 border-b border-line/30 gap-2">
                            <span class="text-teks-redup shrink-0">Nama Penerima</span>
                            <span class="font-bold text-teks text-sm text-right truncate">{{ $order->nama_penerima }}</span>
                        </div>
                        <div class="flex justify-between items-center py-1 border-b border-line/30 gap-2">
                            <span class="text-teks-redup shrink-0">Nomor Telepon</span>
                            <span class="font-mono text-teks text-right">{{ $order->telepon }}</span>
                        </div>
                        <div class="flex justify-between items-center py-1 border-b border-line/30 gap-2">
                            <span class="text-teks-redup shrink-0">Zona Pengiriman</span>
                            <span class="font-medium text-emas text-right">{{ $order->zona_kirim }}</span>
                        </div>
                        <div class="pt-1">
                            <span class="text-teks-redup block mb-1">Alamat Lengkap</span>
                            <p class="text-teks leading-relaxed bg-surface-2 p-3 rounded-xl border border-line/40 text-xs">{{ $order->alamat }}</p>
                        </div>
                    </div>
                </div>

                <!-- Rincian Biaya & Subsidi -->
                <div class="bg-surface rounded-2xl border border-line p-5 sm:p-6 text-xs space-y-3.5 shadow flex flex-col justify-between">
                    <div>
                        <h2 class="text-xs font-semibold text-emas uppercase tracking-wider pb-2 border-b border-line flex items-center space-x-1.5">
                            <svg class="w-4 h-4 text-emas shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Rincian Biaya & Subsidi B2G2C</span>
                        </h2>
                        <div class="space-y-2 mt-3">
                            <div class="flex justify-between items-center py-1 text-teks-redup">
                                <span class="shrink-0">Subtotal Produk</span>
                                <span class="font-mono text-teks">Rp{{ number_format($order->subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center py-1 text-teks-redup">
                                <span class="shrink-0">Ongkos Kirim Standar</span>
                                <span class="font-mono text-teks">Rp{{ number_format($order->ongkir, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center py-2 px-3 text-emerald-400 bg-emerald-950/30 rounded-xl border border-emerald-800/40">
                                <div>
                                    <span class="font-semibold block">Subsidi Logistik Pemda</span>
                                    <span class="text-[10px] text-teks-redup">Mitra {{ config('daerah.sponsor', 'Bank BPD DIY') }}</span>
                                </div>
                                <span class="font-mono font-bold text-sm shrink-0">- Rp{{ number_format($order->subsidi_ongkir, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-between items-center pt-3 border-t-2 border-line text-sm mt-3">
                        <span class="font-bold text-teks">Total Pembayaran</span>
                        <span class="font-mono font-bold text-emas text-base">Rp{{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Daftar Produk dalam Pesanan -->
            <div class="bg-surface rounded-2xl border border-line p-5 sm:p-6 shadow">
                <h2 class="text-xs font-semibold text-emas uppercase tracking-wider pb-3 border-b border-line mb-4">
                    Produk yang Dipesan ({{ $order->items->count() }})
                </h2>

                <div class="divide-y divide-line/40 text-xs">
                    @foreach($order->items as $item)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <span class="font-bold text-teks text-sm block">{{ $item->nama_produk }}</span>
                                <span class="text-[11px] text-teks-redup">
                                    {{ $item->umkmProfile->nama_usaha ?? 'UMKM' }} &bull; {{ $item->qty }} &times; Rp{{ number_format($item->harga, 0, ',', '.') }}
                                </span>
                            </div>
                            <span class="font-mono font-bold text-emas text-sm">
                                Rp{{ number_format($item->harga * $item->qty, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    <!-- Modal Batalkan Pesanan oleh Pembeli -->
    @if($order->status === 'menunggu_bayar')
        <div id="modalBatalPembeli" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm hidden">
            <div class="bg-surface border border-line rounded-2xl max-w-md w-full p-6 shadow-2xl text-xs relative">
                <div class="flex items-center justify-between border-b border-line pb-3 mb-4">
                    <h3 class="text-sm font-serif font-bold text-rose-400">Batalkan Pesanan</h3>
                    <button type="button" onclick="document.getElementById('modalBatalPembeli').classList.add('hidden')"
                            class="text-teks-redup hover:text-teks text-lg leading-none">&times;</button>
                </div>

                <form method="POST" action="{{ route('pesanan.batal', $order->kode) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block font-medium text-teks mb-1.5">Alasan Pembatalan <span class="text-rose-400">*</span></label>
                        <select name="alasan" required class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-teks focus:border-emas">
                            <option value="">Pilih alasan pembatalan...</option>
                            <option value="Ingin mengubah alamat pengiriman">Ingin mengubah alamat pengiriman</option>
                            <option value="Ingin menambah / mengubah produk belanja">Ingin menambah / mengubah produk belanja</option>
                            <option value="Menemukan penawaran lain">Menemukan penawaran lain</option>
                            <option value="Berubah pikiran">Berubah pikiran</option>
                        </select>
                    </div>

                    <p class="text-[11px] text-teks-redup leading-relaxed">
                        Setelah dibatalkan, seluruh kuantitas produk yang Anda pesan akan langsung dikembalikan ke stok katalog UMKM.
                    </p>

                    <div class="flex justify-end space-x-2 pt-2 border-t border-line">
                        <button type="button" onclick="document.getElementById('modalBatalPembeli').classList.add('hidden')"
                                class="px-3.5 py-2 bg-surface-2 text-teks rounded-lg border border-line">Tutup</button>
                        <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-500 text-white font-semibold rounded-lg shadow">
                            Konfirmasi Batalkan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Script Polling Status & Countdown Timer -->
        <script>
            // 1. Countdown Timer 24 Jam (Selalu bilangan bulat tanpa pecahan desimal)
            let sisaDetik = Math.max(0, Math.floor({{ (int) $sisaDetik }}));
            const timerEl = document.getElementById('countdown-timer');

            function updateTimerDisplay() {
                if (!timerEl) return;
                if (sisaDetik <= 0) {
                    timerEl.innerText = 'Waktu Pembayaran Telah Habis';
                    timerEl.classList.add('text-rose-400');
                    location.reload();
                    return;
                }

                const jam = Math.floor(sisaDetik / 3600);
                const menit = Math.floor((sisaDetik % 3600) / 60);
                const detik = Math.floor(sisaDetik % 60);

                const pad = (n) => String(Math.floor(n)).padStart(2, '0');
                timerEl.innerText = `${pad(jam)} jam : ${pad(menit)} menit : ${pad(detik)} detik`;
                sisaDetik--;
            }

            updateTimerDisplay();
            const timerInterval = setInterval(updateTimerDisplay, 1000);

            // 2. Real-time Polling Status Pesanan setiap 2,5 detik
            const pollInterval = setInterval(() => {
                fetch('{{ route("pesanan.status", $order->kode) }}')
                    .then(res => res.json())
                    .then(data => {
                        if (data.status && data.status !== 'menunggu_bayar') {
                            clearInterval(pollInterval);
                            clearInterval(timerInterval);
                            location.reload();
                        }
                    })
                    .catch(err => console.log('Polling status error:', err));
            }, 2500);

            // 3. Render QR Code menggunakan library qrcode terstandarisasi
            function renderOrderQr() {
                const canvas = document.getElementById('qris-canvas');
                if (canvas && canvas.dataset.qrUrl) {
                    if (typeof window.renderQrCode === 'function') {
                        window.renderQrCode(canvas, canvas.dataset.qrUrl);
                    } else if (window.QRCode) {
                        window.QRCode.toCanvas(canvas, canvas.dataset.qrUrl, {
                            width: 220,
                            margin: 2,
                            errorCorrectionLevel: 'M',
                            color: { dark: '#000000', light: '#FFFFFF' }
                        });
                    }
                }
            }
            renderOrderQr();
            window.addEventListener('load', renderOrderQr);
        </script>
    @endif
</x-layouts.app>
