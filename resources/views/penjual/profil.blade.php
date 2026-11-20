<x-layouts.dashboard title="Profil UMKM">
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Header Halaman -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-line">
            <div>
                <h1 class="text-2xl sm:text-3xl font-serif font-bold text-emas tracking-tight">
                    Profil Usaha UMKM
                </h1>
                <p class="text-xs sm:text-sm text-teks-redup mt-1">
                    Kelola data identitas usaha yang ditampilkan di halaman profil mitra resmi.
                </p>
            </div>
            @if ($umkm->is_curated)
                <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-lg bg-surface-2 border border-emas/40 text-emas text-xs">
                    <span class="w-2 h-2 rounded-full bg-emas animate-pulse"></span>
                    <span>Status: Mitra Terkurasi {{ config('daerah.dinas') }}</span>
                </div>
            @endif
        </div>

        <form method="POST" action="{{ route('penjual.profil.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="bg-surface border border-line rounded-xl p-5 sm:p-7 shadow-sm space-y-6">
                <h2 class="text-sm font-semibold text-teks uppercase tracking-wider border-b border-line pb-3">
                    Identitas Toko & Usaha
                </h2>

                <!-- Nama Usaha -->
                <div>
                    <label for="nama_usaha" class="block text-xs sm:text-sm font-medium text-teks mb-1.5">
                        Nama Usaha / Merk UMKM <span class="text-rose-400">*</span>
                    </label>
                    <input type="text"
                           name="nama_usaha"
                           id="nama_usaha"
                           value="{{ old('nama_usaha', $umkm->nama_usaha) }}"
                           required
                           class="w-full px-3.5 py-2.5 rounded-lg bg-surface-2 border border-line text-teks text-sm focus:border-emas focus:ring-1 focus:ring-emas focus:outline-none transition-colors @error('nama_usaha') border-rose-500 @enderror">
                    @error('nama_usaha')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Wilayah & Alamat -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                    <div>
                        <label for="wilayah" class="block text-xs sm:text-sm font-medium text-teks mb-1.5">
                            Wilayah (Kabupaten / Kecamatan) <span class="text-rose-400">*</span>
                        </label>
                        <input type="text"
                               name="wilayah"
                               id="wilayah"
                               value="{{ old('wilayah', $umkm->wilayah) }}"
                               placeholder="Contoh: Bantul, Kota Yogyakarta"
                               required
                               class="w-full px-3.5 py-2.5 rounded-lg bg-surface-2 border border-line text-teks text-sm focus:border-emas focus:ring-1 focus:ring-emas focus:outline-none transition-colors @error('wilayah') border-rose-500 @enderror">
                        @error('wilayah')
                            <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="alamat" class="block text-xs sm:text-sm font-medium text-teks mb-1.5">
                            Alamat Lengkap Workshop / Toko <span class="text-rose-400">*</span>
                        </label>
                        <input type="text"
                               name="alamat"
                               id="alamat"
                               value="{{ old('alamat', $umkm->alamat) }}"
                               placeholder="Nama jalan, nomor, desa/kelurahan"
                               required
                               class="w-full px-3.5 py-2.5 rounded-lg bg-surface-2 border border-line text-teks text-sm focus:border-emas focus:ring-1 focus:ring-emas focus:outline-none transition-colors @error('alamat') border-rose-500 @enderror">
                        @error('alamat')
                            <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Deskripsi Profil Usaha -->
                <div>
                    <label for="deskripsi" class="block text-xs sm:text-sm font-medium text-teks mb-1.5">
                        Deskripsi Profil Usaha <span class="text-rose-400">*</span>
                    </label>
                    <textarea name="deskripsi"
                              id="deskripsi"
                              rows="4"
                              required
                              placeholder="Ceritakan latar belakang usaha, keahlian pengrajin, spesialisasi produk, dan komitmen mutu..."
                              class="w-full px-3.5 py-2.5 rounded-lg bg-surface-2 border border-line text-teks text-sm focus:border-emas focus:ring-1 focus:ring-emas focus:outline-none transition-colors @error('deskripsi') border-rose-500 @enderror">{{ old('deskripsi', $umkm->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Upload Logo Usaha -->
            <div class="bg-surface border border-line rounded-xl p-5 sm:p-7 shadow-sm space-y-6">
                <h2 class="text-sm font-semibold text-teks uppercase tracking-wider border-b border-line pb-3">
                    Logo & Lambang Usaha
                </h2>

                <div class="flex items-start space-x-5">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-surface-2 border border-line overflow-hidden shrink-0 flex items-center justify-center text-emas font-serif font-bold text-2xl">
                        @if ($umkm->logo_url)
                            <img src="{{ $umkm->logo_url }}" alt="{{ $umkm->nama_usaha }}" class="w-full h-full object-cover">
                        @else
                            {{ substr($umkm->nama_usaha, 0, 1) }}
                        @endif
                    </div>
                    <div class="flex-grow space-y-2">
                        <label for="logo" class="block text-xs sm:text-sm font-medium text-teks">
                            Unggah Logo Baru (Opsional, Maks. 2 MB)
                        </label>
                        <input type="file"
                               name="logo"
                               id="logo"
                               accept="image/jpeg,image/png,image/webp"
                               class="w-full px-3.5 py-2 rounded-lg bg-surface-2 border border-line text-teks text-xs sm:text-sm file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-surface file:text-emas hover:file:bg-line cursor-pointer @error('logo') border-rose-500 @enderror">
                        <p class="text-[11px] text-teks-redup">
                            Format yang didukung: JPG, PNG, atau WEBP. Jika belum ada logo, platform menampilkan inisial merk usaha.
                        </p>
                        @error('logo')
                            <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Akun Pengelola -->
            <div class="bg-surface border border-line rounded-xl p-5 sm:p-7 shadow-sm">
                <h2 class="text-sm font-semibold text-teks uppercase tracking-wider border-b border-line pb-3 mb-4">
                    Akun Pengelola Penjual
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm">
                    <div>
                        <span class="text-teks-redup block text-[11px]">Nama Pemilik Akun:</span>
                        <span class="font-medium text-teks">{{ $user->name }}</span>
                    </div>
                    <div>
                        <span class="text-teks-redup block text-[11px]">Email Terdaftar:</span>
                        <span class="font-mono text-teks">{{ $user->email }}</span>
                    </div>
                    <div>
                        <span class="text-teks-redup block text-[11px]">Nomor Kontak:</span>
                        <span class="font-mono text-teks">{{ $user->phone ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-teks-redup block text-[11px]">Role Sistem:</span>
                        <span class="text-emas font-medium">{{ $user->role_label }}</span>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi Simpan -->
            <div class="flex items-center justify-end space-x-3 pt-2">
                <button type="submit"
                        class="px-6 py-2.5 rounded-lg bg-emas hover:bg-emas/90 text-bg text-xs sm:text-sm font-semibold transition-colors cursor-pointer shadow-sm">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
