<x-layouts.dashboard title="Kelola Kategori Produk">
    <!-- Header Section -->
    <div class="mb-6 border-b border-line pb-6">
        <div class="flex items-center space-x-2 text-xs text-teks-redup mb-1">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-emas transition-colors">Dasbor</a>
            <span>&bull;</span>
            <span class="text-emas">Kelola Kategori</span>
        </div>
        <h1 class="text-2xl font-serif font-bold text-emas">
            Kelola Kategori Produk
        </h1>
        <p class="text-xs sm:text-sm text-teks-redup mt-1 max-w-2xl">
            Atur pengelompokan produk oleh-oleh daerah. Kategori yang masih memiliki produk terkait tidak dapat dihapus demi menjaga integritas katalog.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Kolom Kiri: Form Tambah Kategori -->
        <div class="lg:col-span-1">
            <div class="bg-surface border border-line rounded-xl p-6 shadow">
                <h2 class="text-base font-serif font-bold text-emas mb-3 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-emas" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Kategori Baru
                </h2>
                <p class="text-xs text-teks-redup mb-4">
                    Slug URL akan dibuat secara otomatis berdasarkan nama kategori yang Anda masukkan.
                </p>

                <form method="POST" action="{{ route('admin.kategori.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="nama" class="block text-xs font-medium text-teks mb-1.5">
                            Nama Kategori <span class="text-rose-400">*</span>
                        </label>
                        <input type="text"
                               name="nama"
                               id="nama"
                               value="{{ old('nama') }}"
                               placeholder="Contoh: Anyaman & Serat Alam"
                               required
                               class="w-full px-3 py-2 bg-surface-2 border {{ $errors->has('nama') ? 'border-rose-500' : 'border-line' }} rounded-lg text-xs text-teks placeholder-teks-redup focus:outline-none focus:border-emas transition-colors">
                        @error('nama')
                            <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="w-full py-2 bg-emas text-bg text-xs font-semibold rounded-lg hover:bg-[#c2963d] transition-all shadow cursor-pointer">
                        Simpan Kategori Baru
                    </button>
                </form>
            </div>
        </div>

        <!-- Kolom Kanan: Tabel Daftar Kategori & Aksi Edit/Hapus -->
        <div class="lg:col-span-2">
            <div class="bg-surface border border-line rounded-xl overflow-hidden shadow">
                <div class="p-4 sm:p-5 border-b border-line bg-surface-2/40">
                    <h2 class="text-base font-serif font-bold text-emas">
                        Daftar Kategori Aktif ({{ $categories->count() }})
                    </h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-surface-2/60 text-teks-redup border-b border-line text-[11px] uppercase tracking-wider">
                            <tr>
                                <th class="py-3 px-4 font-semibold">Nama Kategori & Slug</th>
                                <th class="py-3 px-4 font-semibold text-center">Produk Terkait</th>
                                <th class="py-3 px-4 font-semibold text-right">Aksi Kelola</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line/60 text-teks">
                            @foreach ($categories as $cat)
                                <tr class="hover:bg-surface-2/40 transition-colors">
                                    <!-- Nama & Slug -->
                                    <td class="py-3.5 px-4">
                                        <div class="font-semibold text-sm text-teks">{{ $cat->nama }}</div>
                                        <div class="font-mono text-[11px] text-teks-redup">slug: /kategori/{{ $cat->slug }}</div>
                                    </td>

                                    <!-- Jumlah Produk -->
                                    <td class="py-3.5 px-4 text-center">
                                        @if ($cat->products_count > 0)
                                            <span class="inline-block px-2.5 py-1 rounded bg-surface-2 border border-line text-xs font-mono font-medium text-emas">
                                                {{ $cat->products_count }} Produk
                                            </span>
                                        @else
                                            <span class="inline-block px-2.5 py-1 rounded bg-surface-2/50 border border-line/50 text-xs font-mono text-teks-redup">
                                                0 Produk (Kosong)
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Aksi Edit & Hapus -->
                                    <td class="py-3.5 px-4 text-right">
                                        <div class="flex items-center justify-end space-x-2">
                                            <!-- Tombol Ubah / Form Modal Ringkas -->
                                            <details class="relative">
                                                <summary class="px-2.5 py-1 rounded-lg bg-surface-2 hover:bg-line border border-line text-xs text-teks transition-colors cursor-pointer list-none">
                                                    Ubah
                                                </summary>
                                                <div class="absolute right-0 mt-2 w-72 p-4 bg-surface border border-line rounded-xl shadow-xl z-20 text-left">
                                                    <h3 class="text-xs font-serif font-bold text-emas mb-2">Ubah Nama Kategori</h3>
                                                    <form method="POST" action="{{ route('admin.kategori.update', $cat->id) }}">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="mb-3">
                                                            <input type="text"
                                                                   name="nama"
                                                                   value="{{ $cat->nama }}"
                                                                   required
                                                                   class="w-full px-2.5 py-1.5 bg-surface-2 border border-line rounded-lg text-xs text-teks focus:outline-none focus:border-emas">
                                                        </div>
                                                        <div class="flex justify-end space-x-2">
                                                            <button type="submit"
                                                                    class="px-3 py-1 bg-emas text-bg text-xs font-semibold rounded-lg hover:bg-[#c2963d]">
                                                                Simpan
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </details>

                                            <!-- Tombol Hapus -->
                                            <form method="POST" action="{{ route('admin.kategori.destroy', $cat->id) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus kategori \'{{ $cat->nama }}\'?')"
                                                        @if ($cat->products_count > 0)
                                                            title="Kategori ini memuat {{ $cat->products_count }} produk dan tidak dapat dihapus."
                                                        @endif
                                                        class="px-2.5 py-1 rounded-lg border text-xs font-medium transition-colors cursor-pointer {{ $cat->products_count > 0 ? 'bg-surface-2/40 text-teks-redup border-line hover:text-rose-400' : 'bg-rose-950/40 text-rose-300 border-rose-800/40 hover:bg-rose-900/60' }}">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
