<x-layouts.dashboard title="Tambah Produk Baru">
    <div class="max-w-4xl mx-auto">
        <!-- Breadcrumbs & Judul -->
        <div class="mb-6">
            <a href="{{ route('penjual.produk.index') }}" class="text-xs text-teks-redup hover:text-emas inline-flex items-center space-x-1 mb-2 transition-colors">
                <span>&larr;</span>
                <span>Kembali ke Daftar Produk</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-serif font-bold text-emas tracking-tight">
                Tambah Produk Baru
            </h1>
            <p class="text-xs sm:text-sm text-teks-redup mt-1">
                Lengkapi formulir di bawah ini untuk mendaftarkan karya kerajinan atau kuliner ke katalog resmi.
            </p>
        </div>

        <form method="POST" action="{{ route('penjual.produk.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="bg-surface border border-line rounded-xl p-5 sm:p-7 shadow-sm space-y-6">
                <h2 class="text-sm font-semibold text-teks uppercase tracking-wider border-b border-line pb-3">
                    Informasi Pokok Produk
                </h2>

                <!-- Nama Produk -->
                <div>
                    <label for="nama" class="block text-xs sm:text-sm font-medium text-teks mb-1.5">
                        Nama Produk <span class="text-rose-400">*</span>
                    </label>
                    <input type="text"
                           name="nama"
                           id="nama"
                           value="{{ old('nama') }}"
                           placeholder="Contoh: Kain Batik Tulis Motif Truntum"
                           required
                           class="w-full px-3.5 py-2.5 rounded-lg bg-surface-2 border border-line text-teks text-sm focus:border-emas focus:ring-1 focus:ring-emas focus:outline-none transition-colors @error('nama') border-rose-500 @enderror">
                    @error('nama')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kategori & Berat -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                    <div>
                        <label for="category_id" class="block text-xs sm:text-sm font-medium text-teks mb-1.5">
                            Kategori <span class="text-rose-400">*</span>
                        </label>
                        <select name="category_id"
                                id="category_id"
                                required
                                class="w-full px-3.5 py-2.5 rounded-lg bg-surface-2 border border-line text-teks text-sm focus:border-emas focus:ring-1 focus:ring-emas focus:outline-none transition-colors @error('category_id') border-rose-500 @enderror">
                            <option value="">Pilih Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="berat_gram" class="block text-xs sm:text-sm font-medium text-teks mb-1.5">
                            Berat Produk (Gram) <span class="text-rose-400">*</span>
                        </label>
                        <input type="number"
                               name="berat_gram"
                               id="berat_gram"
                               value="{{ old('berat_gram', 250) }}"
                               min="1"
                               required
                               class="w-full px-3.5 py-2.5 rounded-lg bg-surface-2 border border-line text-teks text-sm focus:border-emas focus:ring-1 focus:ring-emas focus:outline-none transition-colors @error('berat_gram') border-rose-500 @enderror">
                        @error('berat_gram')
                            <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Harga & Stok -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                    <div>
                        <label for="harga" class="block text-xs sm:text-sm font-medium text-teks mb-1.5">
                            Harga Jual (Rupiah) <span class="text-rose-400">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs text-teks-redup pointer-events-none font-mono">
                                Rp
                            </span>
                            <input type="number"
                                   name="harga"
                                   id="harga"
                                   value="{{ old('harga') }}"
                                   placeholder="Contoh: 175000"
                                   min="500"
                                   step="500"
                                   required
                                   class="w-full pl-10 pr-3.5 py-2.5 rounded-lg bg-surface-2 border border-line text-teks text-sm font-mono focus:border-emas focus:ring-1 focus:ring-emas focus:outline-none transition-colors @error('harga') border-rose-500 @enderror">
                        </div>
                        @error('harga')
                            <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="stok" class="block text-xs sm:text-sm font-medium text-teks mb-1.5">
                            Jumlah Stok <span class="text-rose-400">*</span>
                        </label>
                        <input type="number"
                               name="stok"
                               id="stok"
                               value="{{ old('stok', 10) }}"
                               min="0"
                               required
                               class="w-full px-3.5 py-2.5 rounded-lg bg-surface-2 border border-line text-teks text-sm font-mono focus:border-emas focus:ring-1 focus:ring-emas focus:outline-none transition-colors @error('stok') border-rose-500 @enderror">
                        @error('stok')
                            <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Deskripsi Produk -->
                <div>
                    <label for="deskripsi" class="block text-xs sm:text-sm font-medium text-teks mb-1.5">
                        Deskripsi Spesifikasi Produk <span class="text-rose-400">*</span>
                    </label>
                    <textarea name="deskripsi"
                              id="deskripsi"
                              rows="3"
                              required
                              placeholder="Jelaskan ukuran, bahan material, kegunaan, atau kelengkapan produk..."
                              class="w-full px-3.5 py-2.5 rounded-lg bg-surface-2 border border-line text-teks text-sm focus:border-emas focus:ring-1 focus:ring-emas focus:outline-none transition-colors @error('deskripsi') border-rose-500 @enderror">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Cerita di Balik Karya (Storytelling Budaya) -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="cerita" class="block text-xs sm:text-sm font-medium text-teks">
                            Cerita di Balik Karya (Storytelling Budaya Daerah) <span class="text-rose-400">*</span>
                        </label>
                        <span class="text-[11px] text-emas">Narasi Khas Pesona Jogja</span>
                    </div>
                    <textarea name="cerita"
                              id="cerita"
                              rows="4"
                              required
                              placeholder="Tuliskan 2-3 kalimat mengenai proses pembuatan tradisional, teknik tangan yang dipakai, atau makna motif/rasa bagi masyarakat setempat..."
                              class="w-full px-3.5 py-2.5 rounded-lg bg-surface-2 border border-line text-teks text-sm focus:border-emas focus:ring-1 focus:ring-emas focus:outline-none transition-colors @error('cerita') border-rose-500 @enderror">{{ old('cerita') }}</textarea>
                    <p class="text-[11px] text-teks-redup mt-1">
                        Sesuai SPEC.md: Tulis ringkasan jujur mengenai bahan dan proses secara umum tanpa mengarang klaim sejarah fiktif.
                    </p>
                    @error('cerita')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Upload Foto & Status Penayangan -->
            <div class="bg-surface border border-line rounded-xl p-5 sm:p-7 shadow-sm space-y-6">
                <h2 class="text-sm font-semibold text-teks uppercase tracking-wider border-b border-line pb-3">
                    Foto & Status Penayangan
                </h2>

                <!-- Foto Utama -->
                <div>
                    <label for="foto_utama" class="block text-xs sm:text-sm font-medium text-teks mb-1.5">
                        Foto Utama Produk (JPG, PNG, atau WEBP, Maks. 2 MB)
                    </label>
                    <input type="file"
                           name="foto_utama"
                           id="foto_utama"
                           accept="image/jpeg,image/png,image/webp"
                           class="w-full px-3.5 py-2 rounded-lg bg-surface-2 border border-line text-teks text-xs sm:text-sm file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-surface file:text-emas hover:file:bg-line cursor-pointer @error('foto_utama') border-rose-500 @enderror">
                    <p class="text-[11px] text-teks-redup mt-1.5">
                        Foto akan disimpan ke folder publik dan langsung ditampilkan pada katalog dan rincian produk. Jika dikosongkan, kartu produk akan menampilkan placeholder gelap terkurasi.
                    </p>
                    @error('foto_utama')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status Aktif -->
                <div class="pt-2">
                    <label class="flex items-start space-x-3 cursor-pointer">
                        <input type="checkbox"
                               name="is_active"
                               value="1"
                               {{ old('is_active', true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded bg-surface-2 border-line text-emas focus:ring-emas focus:ring-offset-bg mt-0.5 cursor-pointer">
                        <div>
                            <span class="text-xs sm:text-sm font-medium text-teks">Aktifkan dan Tayangkan di Katalog</span>
                            <p class="text-[11px] text-teks-redup mt-0.5">
                                Jika dinonaktifkan, produk hanya akan tersimpan di dasbor Anda dan disembunyikan dari pembeli.
                            </p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex items-center justify-end space-x-3 pt-2">
                <a href="{{ route('penjual.produk.index') }}"
                   class="px-5 py-2.5 rounded-lg bg-surface-2 hover:bg-line border border-line text-teks text-xs sm:text-sm font-medium transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-lg bg-emas hover:bg-emas/90 text-bg text-xs sm:text-sm font-semibold transition-colors cursor-pointer shadow-sm">
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
