<x-layouts.app title="Pembayaran & Pengiriman">
    <div class="relative py-8 sm:py-12 bg-bg min-h-[70vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Breadcrumbs -->
            <nav class="flex items-center space-x-2 text-xs text-teks-redup mb-6">
                <a href="{{ route('home') }}" class="hover:text-emas transition-colors">Beranda</a>
                <span>&rsaquo;</span>
                <a href="{{ route('keranjang.index') }}" class="hover:text-emas transition-colors">Keranjang</a>
                <span>&rsaquo;</span>
                <span class="text-emas font-medium">Pembayaran & Pengiriman</span>
            </nav>

            <div class="mb-8">
                <h1 class="text-2xl sm:text-3xl font-serif font-bold text-teks tracking-tight">
                    Pengiriman & Pembayaran
                </h1>
                <p class="text-xs sm:text-sm text-teks-redup mt-1">
                    Lengkapi alamat tujuan Anda untuk mendapatkan subsidi ongkos kirim resmi dari {{ config('daerah.sponsor') }}.
                </p>
            </div>

            <!-- Pesan Error / Notifikasi Validasi -->
            @if($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-rose-950/60 border border-rose-800/60 text-rose-300 text-xs sm:text-sm">
                    <div class="flex items-center space-x-2 font-bold mb-1">
                        <svg class="w-4 h-4 text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>Mohon periksa kembali formulir Anda:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 pl-6 text-xs text-rose-300/90">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
                @csrf

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    
                    <!-- Sisi Kiri: Formulir Pengiriman (7 kolom) -->
                    <div class="lg:col-span-7 space-y-6">
                        
                        <!-- Informasi Penerima & Alamat -->
                        <div class="bg-surface rounded-xl border border-line p-5 sm:p-6 space-y-5">
                            <div class="flex items-center space-x-2 pb-3 border-b border-line text-sm font-semibold text-emas uppercase tracking-wider">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>Alamat Pengiriman</span>
                            </div>

                            <!-- Nama Penerima -->
                            <div>
                                <label for="nama_penerima" class="block text-xs font-medium text-teks mb-1.5">
                                    Nama Lengkap Penerima <span class="text-rose-400">*</span>
                                </label>
                                <input type="text"
                                       id="nama_penerima"
                                       name="nama_penerima"
                                       value="{{ old('nama_penerima', $user->name) }}"
                                       required
                                       class="w-full bg-surface-2 border border-line rounded-lg px-3.5 py-2.5 text-xs text-teks placeholder-teks-redup/50 focus:outline-none focus:border-emas focus:ring-1 focus:ring-emas transition-colors"
                                       placeholder="Nama jelas penerima paket">
                            </div>

                            <!-- Nomor Telepon -->
                            <div>
                                <label for="telepon" class="block text-xs font-medium text-teks mb-1.5">
                                    Nomor Telepon / WhatsApp <span class="text-rose-400">*</span>
                                </label>
                                <input type="tel"
                                       id="telepon"
                                       name="telepon"
                                       value="{{ old('telepon', $user->phone) }}"
                                       required
                                       class="w-full bg-surface-2 border border-line rounded-lg px-3.5 py-2.5 text-xs text-teks placeholder-teks-redup/50 focus:outline-none focus:border-emas focus:ring-1 focus:ring-emas transition-colors"
                                       placeholder="Contoh: 081234567890">
                            </div>

                            <!-- Zona Pengiriman -->
                            <div>
                                <label for="zona_kirim" class="block text-xs font-medium text-teks mb-1.5">
                                    Zona Tujuan Pengiriman <span class="text-rose-400">*</span>
                                </label>
                                <div class="relative">
                                    <select id="zona_kirim"
                                            name="zona_kirim"
                                            required
                                            class="w-full bg-surface-2 border border-line rounded-lg px-3.5 py-2.5 text-xs text-teks focus:outline-none focus:border-emas focus:ring-1 focus:ring-emas transition-colors cursor-pointer appearance-none">
                                        @foreach($zonaList as $zonaName => $cost)
                                            <option value="{{ $zonaName }}"
                                                    data-ongkir="{{ $cost }}"
                                                    {{ old('zona_kirim', $defaultZona) === $zonaName ? 'selected' : '' }}>
                                                {{ $zonaName }} (Tarif Asli: Rp{{ number_format($cost, 0, ',', '.') }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-teks-redup">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                                <span class="block text-[11px] text-emerald-400 mt-1">
                                    Tarif resmi disubsidi langsung sebesar {{ $subsidiPersen }}% oleh {{ config('daerah.sponsor') }}.
                                </span>
                            </div>

                            <!-- Alamat Lengkap -->
                            <div>
                                <label for="alamat" class="block text-xs font-medium text-teks mb-1.5">
                                    Alamat Lengkap (Jalan, RT/RW, Kelurahan, Kecamatan, Kota/Kabupaten, Kode Pos) <span class="text-rose-400">*</span>
                                </label>
                                <textarea id="alamat"
                                          name="alamat"
                                          rows="3"
                                          required
                                          class="w-full bg-surface-2 border border-line rounded-lg px-3.5 py-2.5 text-xs text-teks placeholder-teks-redup/50 focus:outline-none focus:border-emas focus:ring-1 focus:ring-emas transition-colors resize-none"
                                          placeholder="Tuliskan alamat lengkap pengiriman untuk kurir...">{{ old('alamat') }}</textarea>
                            </div>

                        </div>

                        <!-- Item yang Dipesan -->
                        <div class="bg-surface rounded-xl border border-line p-5 sm:p-6">
                            <div class="flex items-center justify-between pb-3 border-b border-line mb-4">
                                <span class="text-xs font-semibold text-teks uppercase tracking-wider">
                                    Daftar Barang ({{ $cartItems->sum('qty') }} item)
                                </span>
                                <a href="{{ route('keranjang.index') }}" class="text-xs text-emas hover:underline">
                                    Ubah Keranjang
                                </a>
                            </div>

                            <div class="divide-y divide-line/60">
                                @foreach($cartItems as $item)
                                    <div class="py-3 flex items-center justify-between text-xs">
                                        <div class="flex items-center space-x-3 min-w-0 pr-4">
                                            <div class="w-10 h-10 rounded bg-surface-2 border border-line shrink-0 flex items-center justify-center">
                                                <x-ornamen.gunungan class="w-4 h-4 text-emas/60" />
                                            </div>
                                            <div class="min-w-0">
                                                <span class="font-medium text-teks block truncate">{{ $item->product->nama }}</span>
                                                <span class="text-[11px] text-teks-redup">{{ $item->qty }} &times; @rupiah($item->product->harga)</span>
                                            </div>
                                        </div>
                                        <span class="font-bold text-emas font-serif whitespace-nowrap">
                                            @rupiah($item->product->harga * $item->qty)
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                    </div>

                    <!-- Sisi Kanan: Rincian Biaya & Tombol Pesan (5 kolom) -->
                    <div class="lg:col-span-5">
                        <div class="bg-surface rounded-xl border border-line p-5 sm:p-6 sticky top-24 space-y-6">
                            <h2 class="text-base font-serif font-bold text-teks pb-3 border-b border-line">
                                Rincian Pembayaran
                            </h2>

                            <!-- Baris Biaya Dinamis -->
                            <div class="space-y-3 text-xs">
                                <div class="flex justify-between items-center">
                                    <span class="text-teks-redup">Subtotal Produk</span>
                                    <span class="text-teks font-bold" id="display-subtotal">@rupiah($subtotal)</span>
                                </div>

                                <div class="flex justify-between items-center">
                                    <div class="flex items-center space-x-1">
                                        <span class="text-teks-redup">Ongkos Kirim</span>
                                        <span class="text-[11px] text-teks-redup/70" id="display-zona-name">({{ $defaultZona }})</span>
                                    </div>
                                    <span class="text-teks font-medium" id="display-ongkir">@rupiah($defaultOngkir)</span>
                                </div>

                                <div class="flex justify-between items-center text-emerald-400">
                                    <div class="flex items-center space-x-1">
                                        <span>Subsidi Ongkir Pemda</span>
                                        <span class="text-[10px] px-1.5 py-0.5 rounded bg-emerald-950/80 border border-emerald-800/60 font-semibold">
                                            -{{ $subsidiPersen }}%
                                        </span>
                                    </div>
                                    <span class="font-bold" id="display-subsidi">-@rupiah($defaultSubsidi)</span>
                                </div>

                                <div class="pt-3 border-t border-line flex justify-between items-baseline">
                                    <span class="text-sm font-bold text-teks">Total Tagihan</span>
                                    <span class="text-xl sm:text-2xl font-serif font-bold text-emas" id="display-total">
                                        @rupiah($defaultTotal)
                                    </span>
                                </div>
                            </div>

                            <!-- Banner Penjelasan Konsep B2G2C & BPD DIY -->
                            <div class="bg-surface-2 p-3.5 rounded-lg border border-line text-[11px] text-teks-redup space-y-1.5">
                                <div class="flex items-center space-x-1.5 text-emas font-semibold">
                                    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                    <span>Program Kemitraan Resmi Pemda DIY</span>
                                </div>
                                <p class="leading-relaxed text-teks-redup/90">
                                    Seluruh transaksi di {{ config('daerah.nama_platform') }} diverifikasi kurasi dinas {{ config('daerah.dinas') }} dengan dukungan subsidi pembiayaan logistik dari {{ config('daerah.sponsor') }}.
                                </p>
                            </div>

                            <!-- Tombol Buat Pesanan -->
                            <button type="submit"
                                    class="w-full py-3.5 px-4 rounded-lg bg-emas hover:bg-[#E2B755] text-bg font-bold text-xs sm:text-sm flex items-center justify-center space-x-2 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-emas focus:ring-offset-2 focus:ring-offset-bg cursor-pointer">
                                <span>Buat Pesanan & Bayar (Simulasi)</span>
                                <svg class="w-4 h-4 text-bg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </button>

                            <p class="text-[11px] text-teks-redup/70 text-center">
                                Pembayaran pada demonstrasi ini merupakan simulasi instan tanpa memotong saldo perbankan nyata.
                            </p>

                        </div>
                    </div>

                </div>
            </form>

        </div>
    </div>

    <!-- Script Vanilla JS: Update Rincian Biaya saat Zona Diganti Tanpa Paket Baru -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const zonaSelect = document.getElementById('zona_kirim');
            const displayZonaName = document.getElementById('display-zona-name');
            const displayOngkir = document.getElementById('display-ongkir');
            const displaySubsidi = document.getElementById('display-subsidi');
            const displayTotal = document.getElementById('display-total');

            const subtotal = {{ (int) $subtotal }};
            const subsidiPersen = {{ (int) $subsidiPersen }};

            function formatRupiah(number) {
                return 'Rp' + number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }

            function updatePricing() {
                const selectedOption = zonaSelect.options[zonaSelect.selectedIndex];
                if (!selectedOption) return;

                const ongkir = parseInt(selectedOption.getAttribute('data-ongkir')) || 0;
                const subsidi = Math.floor((ongkir * subsidiPersen) / 100);
                const total = subtotal + ongkir - subsidi;

                if (displayZonaName) {
                    displayZonaName.textContent = '(' + selectedOption.value + ')';
                }
                if (displayOngkir) {
                    displayOngkir.textContent = formatRupiah(ongkir);
                }
                if (displaySubsidi) {
                    displaySubsidi.textContent = '-' + formatRupiah(subsidi);
                }
                if (displayTotal) {
                    displayTotal.textContent = formatRupiah(total);
                }
            }

            zonaSelect.addEventListener('change', updatePricing);
        });
    </script>
</x-layouts.app>
