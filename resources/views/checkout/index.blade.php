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
                    Zona pengiriman dan potongan subsidi ongkos kirim resmi Pemda & {{ config('daerah.sponsor') }} ditentukan otomatis berdasarkan provinsi tujuan.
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
                    
                    <!-- Sisi Kiri: Alamat Pengiriman (7 kolom) -->
                    <div class="lg:col-span-7 space-y-6">
                        
                        @if ($activeAddress)
                            <!-- Kartu Alamat Pengiriman Terpilih -->
                            <div class="bg-surface rounded-2xl border border-line p-5 sm:p-6 shadow space-y-4">
                                <div class="flex items-center justify-between pb-3 border-b border-line">
                                    <div class="flex items-center space-x-2 text-sm font-semibold text-emas uppercase tracking-wider">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span>Alamat Pengiriman</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <button type="button"
                                                onclick="document.getElementById('modalPilihAlamat').classList.remove('hidden')"
                                                class="px-2.5 py-1 text-xs text-emas hover:underline font-medium cursor-pointer">
                                            Ganti Alamat
                                        </button>
                                        <button type="button"
                                                onclick="document.getElementById('modalTambahAlamatCheckout').classList.remove('hidden')"
                                                class="px-2.5 py-1 bg-surface-2 hover:bg-line border border-line text-xs rounded-lg text-teks transition-colors cursor-pointer">
                                            + Tambah
                                        </button>
                                    </div>
                                </div>

                                <!-- Detail Alamat Aktif -->
                                <div id="displayAlamatAktif" class="text-xs space-y-2">
                                    <div class="flex items-center space-x-2">
                                        <span id="displayLabel" class="px-2 py-0.5 rounded bg-surface-2 border border-line font-medium text-teks text-[11px]">
                                            {{ $activeAddress->label }}
                                        </span>
                                        <span class="font-bold text-sm text-teks" id="displayNama">
                                            {{ $activeAddress->nama_penerima }}
                                        </span>
                                        <span class="text-teks-redup font-mono" id="displayTelepon">
                                            ({{ $activeAddress->telepon }})
                                        </span>
                                    </div>

                                    <p class="text-teks leading-relaxed" id="displayAlamatLengkap">
                                        {{ $activeAddress->alamat_lengkap }}
                                    </p>

                                    <!-- Auto-Deteksi Zona & Info Subsidi -->
                                    <div class="p-3 rounded-xl bg-surface-2 border border-line flex items-center justify-between text-xs mt-3">
                                        <div>
                                            <span class="text-[10px] text-teks-redup uppercase block">Zona Pengiriman Terdeteksi</span>
                                            <span class="font-bold text-teks" id="displayZonaTeks">{{ $defaultZona }}</span>
                                            <span class="text-[11px] text-teks-redup block">(Provinsi: <span id="displayProvinsiTeks">{{ $activeAddress->provinsi }}</span>)</span>
                                        </div>
                                        <div class="text-right">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-950/70 text-emerald-300 border border-emerald-800/40">
                                                Subsidi {{ $subsidiPersen }}% Aktif
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Input Hidden untuk Kirim Form -->
                                <input type="hidden" name="address_id" id="input_address_id" value="{{ $activeAddress->id }}">
                                <input type="hidden" name="nama_penerima" id="input_nama_penerima" value="{{ $activeAddress->nama_penerima }}">
                                <input type="hidden" name="telepon" id="input_telepon" value="{{ $activeAddress->telepon }}">
                                <input type="hidden" name="alamat" id="input_alamat" value="{{ $activeAddress->alamat_lengkap }}">
                                <input type="hidden" name="provinsi" id="input_provinsi" value="{{ $activeAddress->provinsi }}">
                                <input type="hidden" name="zona_kirim" id="input_zona_kirim" value="{{ $defaultZona }}">
                            </div>

                        @else
                            <!-- Formulir Alamat Pertama Kali (Jika Belum Punya Alamat Tersimpan) -->
                            <div class="bg-surface rounded-2xl border border-line p-5 sm:p-6 shadow space-y-4">
                                <div class="flex items-center space-x-2 pb-3 border-b border-line text-sm font-semibold text-emas uppercase tracking-wider">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    </svg>
                                    <span>Lengkapi Alamat Pengiriman</span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                    <div>
                                        <label class="block font-medium text-teks mb-1">Nama Lengkap Penerima <span class="text-rose-400">*</span></label>
                                        <input type="text" name="nama_penerima" value="{{ old('nama_penerima', $user->name) }}" required
                                               class="w-full bg-surface-2 border border-line rounded-lg px-3 py-2 text-teks focus:border-emas">
                                    </div>
                                    <div>
                                        <label class="block font-medium text-teks mb-1">Nomor Telepon / WA <span class="text-rose-400">*</span></label>
                                        <input type="tel" name="telepon" value="{{ old('telepon', $user->phone) }}" required
                                               class="w-full bg-surface-2 border border-line rounded-lg px-3 py-2 text-teks font-mono focus:border-emas">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                    <div>
                                        <label class="block font-medium text-teks mb-1">Provinsi Tujuan <span class="text-rose-400">*</span></label>
                                        <select name="provinsi" id="selectProvinsiBaru" required onchange="handleProvinsiChange(this.value)"
                                                class="w-full bg-surface-2 border border-line rounded-lg px-3 py-2 text-teks focus:border-emas">
                                            <option value="">Pilih Provinsi...</option>
                                            @foreach($provinsiList as $prov)
                                                <option value="{{ $prov }}" {{ old('provinsi') === $prov ? 'selected' : '' }}>{{ $prov }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block font-medium text-teks mb-1">Kota / Kabupaten <span class="text-rose-400">*</span></label>
                                        <input type="text" name="kota" id="inputKotaBaru" placeholder="Ketik atau pilih kota" required list="datalistKotaBaru"
                                               class="w-full bg-surface-2 border border-line rounded-lg px-3 py-2 text-teks focus:border-emas">
                                        <datalist id="datalistKotaBaru"></datalist>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                                    <div>
                                        <label class="block font-medium text-teks mb-1">Kecamatan <span class="text-rose-400">*</span></label>
                                        <input type="text" name="kecamatan" required placeholder="Nama kecamatan"
                                               class="w-full bg-surface-2 border border-line rounded-lg px-3 py-2 text-teks focus:border-emas">
                                    </div>
                                    <div>
                                        <label class="block font-medium text-teks mb-1">Kode Pos <span class="text-rose-400">*</span></label>
                                        <input type="text" name="kode_pos" required placeholder="Kode pos" maxlength="10"
                                               class="w-full bg-surface-2 border border-line rounded-lg px-3 py-2 text-teks font-mono focus:border-emas">
                                    </div>
                                    <div>
                                        <label class="block font-medium text-teks mb-1">Label Alamat</label>
                                        <input type="text" name="label" value="Rumah" required
                                               class="w-full bg-surface-2 border border-line rounded-lg px-3 py-2 text-teks focus:border-emas">
                                    </div>
                                </div>

                                <div class="text-xs">
                                    <label class="block font-medium text-teks mb-1">Alamat Jalan / Gedung / No. Rumah <span class="text-rose-400">*</span></label>
                                    <textarea name="alamat" rows="2" required placeholder="Nama jalan, nomor rumah, RT/RW, gedung/blok..."
                                              class="w-full bg-surface-2 border border-line rounded-lg px-3 py-2 text-teks focus:border-emas">{{ old('alamat') }}</textarea>
                                </div>

                                <input type="hidden" name="zona_kirim" id="input_zona_kirim" value="{{ $defaultZona }}">
                            </div>
                        @endif

                        <!-- Slot Sponsor BUMD Penjamin Subsidi -->
                        <div class="bg-surface rounded-2xl border border-line/60 p-4 flex items-center space-x-3 text-xs">
                            <div class="w-10 h-10 rounded-xl bg-surface-2 border border-line flex items-center justify-center shrink-0 text-emas">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <div>
                                <span class="font-bold text-teks block">Penjamin Subsidi Pengiriman Resmi:</span>
                                <span class="text-teks-redup leading-relaxed">
                                    {{ config('daerah.sponsor', 'Bank Pembangunan Daerah DIY') }} bekerja sama dengan {{ config('daerah.dinas') }} menjamin subsidi 50% biaya pengiriman untuk memberdayakan produk lokal UMKM.
                                </span>
                            </div>
                        </div>

                    </div>

                    <!-- Sisi Kanan: Ringkasan Belanja & Subsidi (5 kolom) -->
                    <div class="lg:col-span-5">
                        <div class="bg-surface rounded-2xl border border-line p-5 sm:p-6 shadow sticky top-24 space-y-5">
                            
                            <h2 class="text-sm font-semibold text-emas uppercase tracking-wider pb-3 border-b border-line flex items-center justify-between">
                                <span>Ringkasan Belanja</span>
                                <span class="text-xs text-teks-redup font-normal font-sans">{{ $cartItems->sum('qty') }} Produk</span>
                            </h2>

                            <!-- Daftar Produk Singkat -->
                            <div class="max-h-56 overflow-y-auto space-y-3 pr-1 text-xs">
                                @foreach($cartItems as $item)
                                    <div class="flex items-center justify-between py-1 border-b border-line/30 last:border-none">
                                        <div class="min-w-0 pr-2">
                                            <span class="block font-semibold text-teks truncate">{{ $item->product->nama }}</span>
                                            <span class="text-[11px] text-teks-redup font-mono">{{ $item->qty }} &times; Rp{{ number_format($item->product->harga, 0, ',', '.') }}</span>
                                        </div>
                                        <span class="font-mono font-medium text-teks shrink-0">
                                            Rp{{ number_format($item->product->harga * $item->qty, 0, ',', '.') }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Kalkulasi Finansial & Subsidi -->
                            <div class="border-t border-line pt-4 space-y-2.5 text-xs">
                                <div class="flex justify-between text-teks-redup">
                                    <span>Subtotal Produk</span>
                                    <span class="font-mono text-teks font-medium">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>

                                <div class="flex justify-between text-teks-redup">
                                    <span>Ongkos Kirim Standar</span>
                                    <span class="font-mono text-teks font-medium" id="ringkasan-ongkir">
                                        Rp{{ number_format($defaultOngkir, 0, ',', '.') }}
                                    </span>
                                </div>

                                <div class="flex justify-between text-emerald-400 bg-emerald-950/20 p-2.5 rounded-xl border border-emerald-800/30">
                                    <div>
                                        <span class="font-semibold block">Subsidi Logistik Pemda</span>
                                        <span class="text-[10px] text-teks-redup block">{{ $subsidiPersen }}% ditanggung BPD</span>
                                    </div>
                                    <span class="font-mono font-bold self-center" id="ringkasan-subsidi">
                                        - Rp{{ number_format($defaultSubsidi, 0, ',', '.') }}
                                    </span>
                                </div>

                                <div class="border-t-2 border-line pt-3 flex justify-between items-center text-sm">
                                    <span class="font-bold text-teks">Total Pembayaran</span>
                                    <span class="font-mono font-bold text-emas text-lg" id="ringkasan-total">
                                        Rp{{ number_format($defaultTotal, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            <!-- Tombol Lanjut ke QRIS -->
                            <button type="submit"
                                    id="btn-submit-checkout"
                                    class="w-full py-3.5 px-4 bg-emas hover:bg-[#c2963d] text-bg font-bold text-xs sm:text-sm rounded-xl shadow-lg transition-all flex items-center justify-center space-x-2 cursor-pointer active:scale-95">
                                <svg class="w-4 h-4 text-bg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                <span>Lanjutkan ke Pembayaran QRIS</span>
                            </button>

                            <p class="text-[10px] text-center text-teks-redup">
                                Transaksi aman dengan enkripsi database lockForUpdate & B2G2C compliance.
                            </p>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- Modal Pilih Alamat Lain -->
    @if(isset($addresses) && $addresses->isNotEmpty())
        <div id="modalPilihAlamat" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm hidden overflow-y-auto">
            <div class="bg-surface border border-line rounded-2xl max-w-lg w-full p-6 shadow-2xl my-8 relative">
                <div class="flex items-center justify-between border-b border-line pb-4 mb-4">
                    <h3 class="text-base font-serif font-bold text-emas">Pilih Alamat Pengiriman</h3>
                    <button type="button" onclick="document.getElementById('modalPilihAlamat').classList.add('hidden')"
                            class="text-teks-redup hover:text-teks text-xl leading-none">&times;</button>
                </div>

                <div class="space-y-3 max-h-80 overflow-y-auto pr-1 text-xs mb-4">
                    @foreach($addresses as $addr)
                        @php
                            $addrOngkir = \App\Services\WilayahService::hitungBiayaKirim($addr->provinsi);
                        @endphp
                        <div class="p-4 rounded-xl border {{ $activeAddress && $activeAddress->id === $addr->id ? 'border-emas bg-surface-2' : 'border-line hover:border-teks-redup' }} cursor-pointer transition-colors"
                             onclick="pilihAlamatDanUpdate({{ json_encode($addr) }}, {{ json_encode($addrOngkir) }})">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="font-bold text-teks">{{ $addr->label }} &bull; {{ $addr->nama_penerima }}</span>
                                <span class="font-mono text-emerald-400 text-[11px]">{{ $addrOngkir['zona'] }}</span>
                            </div>
                            <p class="text-teks-redup line-clamp-2">{{ $addr->alamat_lengkap }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-between items-center pt-3 border-t border-line text-xs">
                    <button type="button"
                            onclick="document.getElementById('modalPilihAlamat').classList.add('hidden'); document.getElementById('modalTambahAlamatCheckout').classList.remove('hidden');"
                            class="text-emas hover:underline font-medium">
                        + Tambah Alamat Baru
                    </button>
                    <button type="button" onclick="document.getElementById('modalPilihAlamat').classList.add('hidden')"
                            class="px-4 py-2 bg-surface-2 hover:bg-line text-teks rounded-lg border border-line">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Tambah Alamat Baru di Checkout -->
    <div id="modalTambahAlamatCheckout" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm hidden overflow-y-auto">
        <div class="bg-surface border border-line rounded-2xl max-w-lg w-full p-6 shadow-2xl my-8 relative text-xs">
            <div class="flex items-center justify-between border-b border-line pb-4 mb-4">
                <h3 class="text-base font-serif font-bold text-emas">Tambah Alamat Baru</h3>
                <button type="button" onclick="document.getElementById('modalTambahAlamatCheckout').classList.add('hidden')"
                        class="text-teks-redup hover:text-teks text-xl leading-none">&times;</button>
            </div>

            <form id="formTambahAlamatAjax" onsubmit="submitAlamatAjax(event)" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-medium text-teks mb-1">Label Alamat</label>
                        <input type="text" name="label" placeholder="Rumah/Kantor" required
                               class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-teks focus:border-emas">
                    </div>
                    <div>
                        <label class="block font-medium text-teks mb-1">Nama Penerima</label>
                        <input type="text" name="nama_penerima" placeholder="Nama jelas" required
                               class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-teks focus:border-emas">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-medium text-teks mb-1">Nomor Telepon</label>
                        <input type="tel" name="telepon" placeholder="08xxxxxxxx" required
                               class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-teks font-mono focus:border-emas">
                    </div>
                    <div>
                        <label class="block font-medium text-teks mb-1">Provinsi</label>
                        <select name="provinsi" required onchange="loadKotaCheckout(this.value)"
                                class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-teks focus:border-emas">
                            <option value="">Pilih Provinsi...</option>
                            @foreach($provinsiList as $p)
                                <option value="{{ $p }}">{{ $p }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-medium text-teks mb-1">Kota/Kabupaten</label>
                        <input type="text" name="kota" id="kotaCheckoutAjax" list="datalistKotaCheckout" required placeholder="Kota"
                               class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-teks focus:border-emas">
                        <datalist id="datalistKotaCheckout"></datalist>
                    </div>
                    <div>
                        <label class="block font-medium text-teks mb-1">Kecamatan</label>
                        <input type="text" name="kecamatan" required placeholder="Kecamatan"
                               class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-teks focus:border-emas">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-medium text-teks mb-1">Kode Pos</label>
                        <input type="text" name="kode_pos" required placeholder="Kode Pos" maxlength="10"
                               class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-teks font-mono focus:border-emas">
                    </div>
                    <div class="col-span-2">
                        <label class="block font-medium text-teks mb-1">Patokan (Opsional)</label>
                        <input type="text" name="patokan" placeholder="Dekat ..."
                               class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-teks focus:border-emas">
                    </div>
                </div>

                <div>
                    <label class="block font-medium text-teks mb-1">Alamat Jalan Lengkap</label>
                    <textarea name="alamat_jalan" rows="2" required placeholder="Jalan, nomor, RT/RW..."
                              class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-teks focus:border-emas"></textarea>
                </div>

                <div class="flex justify-end space-x-2 pt-3 border-t border-line">
                    <button type="button" onclick="document.getElementById('modalTambahAlamatCheckout').classList.add('hidden')"
                            class="px-4 py-2 bg-surface-2 text-teks rounded-lg border border-line">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-emas hover:bg-[#c2963d] text-bg font-semibold rounded-lg shadow">
                        Simpan & Gunakan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script Kalkulasi Otomatis -->
    <script>
        const subtotal = {{ $subtotal }};
        const subsidiPersen = {{ $subsidiPersen }};

        function formatRupiah(num) {
            return 'Rp' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function updateRingkasan(ongkir, subsidi) {
            const total = subtotal + ongkir - subsidi;
            document.getElementById('ringkasan-ongkir').innerText = formatRupiah(ongkir);
            document.getElementById('ringkasan-subsidi').innerText = '- ' + formatRupiah(subsidi);
            document.getElementById('ringkasan-total').innerText = formatRupiah(total);
        }

        function pilihAlamatDanUpdate(addr, ongkirInfo) {
            // Update input hidden
            document.getElementById('input_address_id').value = addr.id;
            document.getElementById('input_nama_penerima').value = addr.nama_penerima;
            document.getElementById('input_telepon').value = addr.telepon;
            document.getElementById('input_provinsi').value = addr.provinsi;
            document.getElementById('input_zona_kirim').value = ongkirInfo.zona;

            // Buat alamat lengkap string
            const patokan = addr.patokan ? ' (Patokan: ' + addr.patokan + ')' : '';
            const lengkap = addr.alamat_jalan + ', Kec. ' + addr.kecamatan + ', ' + addr.kota + ', ' + addr.provinsi + ' ' + addr.kode_pos + patokan;
            document.getElementById('input_alamat').value = lengkap;

            // Update Tampilan DOM
            document.getElementById('displayLabel').innerText = addr.label;
            document.getElementById('displayNama').innerText = addr.nama_penerima;
            document.getElementById('displayTelepon').innerText = '(' + addr.telepon + ')';
            document.getElementById('displayAlamatLengkap').innerText = lengkap;
            document.getElementById('displayZonaTeks').innerText = ongkirInfo.zona;
            document.getElementById('displayProvinsiTeks').innerText = addr.provinsi;

            // Update Angka Finansial
            updateRingkasan(ongkirInfo.ongkir, ongkirInfo.subsidi);

            // Tutup modal
            document.getElementById('modalPilihAlamat').classList.add('hidden');
        }

        function loadKotaCheckout(prov) {
            const list = document.getElementById('datalistKotaCheckout');
            list.innerHTML = '';
            if (!prov) return;
            fetch('{{ route("wilayah.kota") }}?provinsi=' + encodeURIComponent(prov))
                .then(r => r.json())
                .then(d => {
                    if (d.kota) {
                        d.kota.forEach(k => {
                            const opt = document.createElement('option');
                            opt.value = k;
                            list.appendChild(opt);
                        });
                    }
                });
        }

        function handleProvinsiChange(prov) {
            loadKotaCheckout(prov);
            if (!prov) return;
            fetch('{{ route("wilayah.ongkir") }}?provinsi=' + encodeURIComponent(prov))
                .then(r => r.json())
                .then(info => {
                    document.getElementById('input_zona_kirim').value = info.zona;
                    updateRingkasan(info.ongkir, info.subsidi);
                });
        }

        function submitAlamatAjax(e) {
            e.preventDefault();
            const form = document.getElementById('formTambahAlamatAjax');
            const data = new FormData(form);
            data.append('is_utama', '1');

            fetch('{{ route("alamat.store") }}', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: data
            })
            .then(res => res.json())
            .then(res => {
                if (res.success && res.address) {
                    location.reload();
                } else {
                    alert('Gagal menambahkan alamat. Mohon periksa kelengkapan form.');
                }
            })
            .catch(err => {
                location.reload();
            });
        }
    </script>
</x-layouts.app>
