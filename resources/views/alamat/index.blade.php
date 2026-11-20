<x-layouts.app title="Buku Alamat Pengiriman">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Header Halaman -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-line pb-6 mb-8">
            <div>
                <div class="flex items-center space-x-2 text-xs text-teks-redup mb-1">
                    <a href="{{ route('home') }}" class="hover:text-emas transition-colors">Beranda</a>
                    <span>&bull;</span>
                    <span class="text-emas">Buku Alamat</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-serif font-bold text-emas">
                    Buku Alamat Pengiriman
                </h1>
                <p class="text-xs sm:text-sm text-teks-redup mt-1">
                    Atur alamat pengiriman Anda untuk auto-deteksi zona pengiriman dan subsidi ongkos kirim resmi Pemda.
                </p>
            </div>

            <button type="button"
                    onclick="document.getElementById('modalTambahAlamat').classList.remove('hidden')"
                    class="px-4 py-2.5 bg-emas hover:bg-[#c2963d] text-bg font-semibold text-xs rounded-xl shadow transition-all cursor-pointer inline-flex items-center space-x-2 self-start sm:self-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>+ Tambah Alamat Baru</span>
            </button>
        </div>

        <!-- Daftar Alamat Tersimpan -->
        @if ($addresses->isEmpty())
            <div class="bg-surface border border-line rounded-2xl p-12 text-center shadow">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-surface-2 border border-line flex items-center justify-center text-emas">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <h2 class="text-base font-serif font-bold text-emas mb-1">Belum Ada Alamat Pengiriman</h2>
                <p class="text-xs text-teks-redup max-w-sm mx-auto mb-6">
                    Tambahkan alamat tempat tinggal atau kantor Anda untuk mempermudah proses belanja dan kalkulasi subsidi ongkir.
                </p>
                <button type="button"
                        onclick="document.getElementById('modalTambahAlamat').classList.remove('hidden')"
                        class="px-4 py-2 bg-emas text-bg text-xs font-semibold rounded-lg hover:bg-[#c2963d] transition-all cursor-pointer">
                    Tambah Alamat Sekarang
                </button>
            </div>
        @else
            <div class="grid grid-cols-1 gap-4 mb-8">
                @foreach ($addresses as $addr)
                    @php
                        $ongkirInfo = \App\Services\WilayahService::hitungBiayaKirim($addr->provinsi);
                    @endphp
                    <div class="bg-surface border {{ $addr->is_utama ? 'border-emas/70 ring-1 ring-emas/30' : 'border-line' }} rounded-2xl p-5 sm:p-6 shadow transition-all">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-line/50 pb-3 mb-3">
                            <div class="flex items-center space-x-2.5">
                                <span class="px-2.5 py-0.5 rounded text-[11px] font-semibold bg-surface-2 border border-line text-teks">
                                    {{ $addr->label }}
                                </span>
                                @if ($addr->is_utama)
                                    <span class="px-2.5 py-0.5 rounded text-[11px] font-semibold bg-emas/20 text-emas border border-emas/40">
                                        Alamat Utama
                                    </span>
                                @endif
                            </div>

                            <div class="text-xs text-teks-redup font-mono">
                                Terdeteksi: <strong class="text-emerald-400 font-sans">{{ $ongkirInfo['zona'] }}</strong> (Subsidi {{ $ongkirInfo['subsidi_persen'] }}%)
                            </div>
                        </div>

                        <!-- Data Penerima & Alamat -->
                        <div class="mb-4 text-xs">
                            <div class="font-bold text-sm text-teks mb-0.5">{{ $addr->nama_penerima }}</div>
                            <div class="text-teks-redup font-mono mb-2">{{ $addr->telepon }}</div>
                            <p class="text-teks leading-relaxed">
                                {{ $addr->alamat_lengkap }}
                            </p>
                        </div>

                        <!-- Aksi Tombol -->
                        <div class="flex items-center justify-between border-t border-line/40 pt-3">
                            <div>
                                @if (!$addr->is_utama)
                                    <form method="POST" action="{{ route('alamat.utama', $addr->id) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="text-xs text-teks-redup hover:text-emas transition-colors cursor-pointer font-medium">
                                            Jadikan Alamat Utama
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-emerald-400 font-medium flex items-center">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Digunakan Saat Checkout
                                    </span>
                                @endif
                            </div>

                            <form method="POST" action="{{ route('alamat.destroy', $addr->id) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus alamat ini?')"
                                        class="text-xs text-rose-400/80 hover:text-rose-300 transition-colors cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Modal Form Tambah Alamat Baru -->
    <div id="modalTambahAlamat" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm hidden overflow-y-auto">
        <div class="bg-surface border border-line rounded-2xl max-w-lg w-full p-6 shadow-2xl my-8 relative">
            <div class="flex items-center justify-between border-b border-line pb-4 mb-4">
                <h3 class="text-lg font-serif font-bold text-emas">Tambah Alamat Pengiriman Baru</h3>
                <button type="button"
                        onclick="document.getElementById('modalTambahAlamat').classList.add('hidden')"
                        class="text-teks-redup hover:text-teks text-xl leading-none">&times;</button>
            </div>

            <form method="POST" action="{{ route('alamat.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-teks mb-1">Label Alamat</label>
                        <input type="text" name="label" placeholder="Rumah / Kantor / Kos" required
                               class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-xs text-teks focus:outline-none focus:border-emas">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-teks mb-1">Nama Lengkap Penerima</label>
                        <input type="text" name="nama_penerima" placeholder="Nama penerima" required
                               class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-xs text-teks focus:outline-none focus:border-emas">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-teks mb-1">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="telepon" placeholder="08xxxxxxxxxx" required
                               class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-xs text-teks font-mono focus:outline-none focus:border-emas">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-teks mb-1">Provinsi Tujuan</label>
                        <select name="provinsi" id="selectProvinsiModal" required
                                onchange="loadKotaModal(this.value)"
                                class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-xs text-teks focus:outline-none focus:border-emas">
                            <option value="">Pilih Provinsi...</option>
                            @foreach ($provinsiList as $prov)
                                <option value="{{ $prov }}">{{ $prov }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-teks mb-1">Kota / Kabupaten</label>
                        <input type="text" name="kota" id="inputKotaModal" placeholder="Pilih atau ketik kota" required
                               list="datalistKotaModal"
                               class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-xs text-teks focus:outline-none focus:border-emas">
                        <datalist id="datalistKotaModal"></datalist>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-teks mb-1">Kecamatan</label>
                        <input type="text" name="kecamatan" placeholder="Nama kecamatan" required
                               class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-xs text-teks focus:outline-none focus:border-emas">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-teks mb-1">Kode Pos</label>
                        <input type="text" name="kode_pos" placeholder="55xxx" required maxlength="10"
                               class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-xs text-teks font-mono focus:outline-none focus:border-emas">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-teks mb-1">Patokan / Keterangan Lain (Opsional)</label>
                        <input type="text" name="patokan" placeholder="Dekat masjid / cat pagar putih"
                               class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-xs text-teks focus:outline-none focus:border-emas">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-teks mb-1">Alamat Jalan / Gedung / No. Rumah</label>
                    <textarea name="alamat_jalan" rows="2" placeholder="Nama jalan, nomor rumah, RT/RW, gedung/blok..." required
                              class="w-full px-3 py-2 bg-surface-2 border border-line rounded-lg text-xs text-teks focus:outline-none focus:border-emas"></textarea>
                </div>

                <div class="flex items-center space-x-2 pt-1">
                    <input type="checkbox" name="is_utama" id="checkIsUtamaModal" value="1"
                           class="w-4 h-4 rounded border-line bg-surface-2 text-emas focus:ring-emas">
                    <label for="checkIsUtamaModal" class="text-xs text-teks-redup">Atur sebagai alamat utama pengiriman</label>
                </div>

                <div class="flex justify-end space-x-3 pt-3 border-t border-line">
                    <button type="button"
                            onclick="document.getElementById('modalTambahAlamat').classList.add('hidden')"
                            class="px-4 py-2 bg-surface-2 hover:bg-line text-teks text-xs rounded-lg border border-line">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2 bg-emas hover:bg-[#c2963d] text-bg font-semibold text-xs rounded-lg shadow">
                        Simpan Alamat
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function loadKotaModal(provinsi) {
            const datalist = document.getElementById('datalistKotaModal');
            datalist.innerHTML = '';
            if (!provinsi) return;

            fetch('{{ route("wilayah.kota") }}?provinsi=' + encodeURIComponent(provinsi))
                .then(res => res.json())
                .then(data => {
                    if (data.kota && data.kota.length) {
                        data.kota.forEach(k => {
                            const opt = document.createElement('option');
                            opt.value = k;
                            datalist.appendChild(opt);
                        });
                    }
                });
        }
    </script>
</x-layouts.app>
