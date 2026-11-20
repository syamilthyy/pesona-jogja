<x-layouts.dashboard title="Kurasi Produk UMKM">
    <!-- Header Section -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-line pb-6">
        <div>
            <div class="flex items-center space-x-2 text-xs text-teks-redup mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-emas transition-colors">Dasbor</a>
                <span>&bull;</span>
                <span class="text-emas">Kurasi Produk</span>
            </div>
            <h1 class="text-2xl font-serif font-bold text-emas">
                Kurasi & Pengawasan Produk
            </h1>
            <p class="text-xs sm:text-sm text-teks-redup mt-1 max-w-2xl">
                Kendali mutu produk UMKM daerah. Produk yang dinonaktifkan otomatis disembunyikan dari katalog publik pembeli, beranda, dan pencarian.
            </p>
        </div>
    </div>

    <!-- Filter & Pencarian Bar -->
    <div class="bg-surface border border-line rounded-xl p-4 mb-6 shadow">
        <form method="GET" action="{{ route('admin.produk.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <!-- Pencarian -->
            <div>
                <label class="block text-[11px] font-medium text-teks-redup mb-1">Cari Produk / UMKM</label>
                <input type="text"
                       name="q"
                       value="{{ $search ?? '' }}"
                       placeholder="Nama produk atau UMKM..."
                       class="w-full px-3 py-1.5 bg-surface-2 border border-line rounded-lg text-xs text-teks placeholder-teks-redup focus:outline-none focus:border-emas transition-colors">
            </div>

            <!-- Filter Kategori -->
            <div>
                <label class="block text-[11px] font-medium text-teks-redup mb-1">Kategori</label>
                <select name="kategori_id"
                        class="w-full px-3 py-1.5 bg-surface-2 border border-line rounded-lg text-xs text-teks focus:outline-none focus:border-emas transition-colors">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ ($kategoriId == $cat->id) ? 'selected' : '' }}>
                            {{ $cat->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Status -->
            <div>
                <label class="block text-[11px] font-medium text-teks-redup mb-1">Status Publikasi</label>
                <select name="status"
                        class="w-full px-3 py-1.5 bg-surface-2 border border-line rounded-lg text-xs text-teks focus:outline-none focus:border-emas transition-colors">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ ($status === 'aktif') ? 'selected' : '' }}>Hanya Produk Aktif (Tayang)</option>
                    <option value="nonaktif" {{ ($status === 'nonaktif') ? 'selected' : '' }}>Hanya Produk Nonaktif (Disembunyikan)</option>
                </select>
            </div>

            <!-- Tombol Filter -->
            <div class="flex items-end space-x-2">
                <button type="submit"
                        class="flex-1 py-1.5 bg-emas text-bg text-xs font-semibold rounded-lg hover:bg-[#c2963d] transition-all">
                    Terapkan Filter
                </button>
                @if ($search || $kategoriId || $status)
                    <a href="{{ route('admin.produk.index') }}"
                       class="px-3 py-1.5 bg-surface-2 text-teks-redup hover:text-teks text-xs rounded-lg border border-line transition-all">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Kurasi Produk -->
    <div class="bg-surface border border-line rounded-xl overflow-hidden shadow">
        @if ($products->isEmpty())
            <div class="p-12 text-center text-teks-redup text-sm">
                Tidak ada produk yang sesuai dengan kriteria filter.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-surface-2/60 text-teks-redup border-b border-line text-[11px] uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4 font-semibold">Produk</th>
                            <th class="py-3 px-4 font-semibold">UMKM Produsen</th>
                            <th class="py-3 px-4 font-semibold">Kategori</th>
                            <th class="py-3 px-4 font-semibold">Harga & Stok</th>
                            <th class="py-3 px-4 font-semibold text-center">Status Publik</th>
                            <th class="py-3 px-4 font-semibold text-right">Aksi Kurasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line/60 text-teks">
                        @foreach ($products as $produk)
                            <tr class="hover:bg-surface-2/40 transition-colors {{ !$produk->is_active ? 'opacity-70 bg-surface-2/20' : '' }}">
                                <!-- Produk (Thumbnail & Info) -->
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-12 h-12 rounded-lg bg-[#0F0D0C] border border-line flex items-center justify-center shrink-0 overflow-hidden">
                                            @if ($produk->foto_url)
                                                <img src="{{ $produk->foto_url }}" alt="" class="w-full h-full object-cover">
                                            @else
                                                <span class="text-xs font-mono text-teks-redup">PJ</span>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-semibold text-sm text-teks">{{ $produk->nama }}</div>
                                            <div class="text-[11px] text-teks-redup truncate max-w-xs">{{ Str::limit($produk->cerita ?? $produk->deskripsi, 60) }}</div>
                                        </div>
                                    </div>
                                </td>

                                <!-- UMKM Produsen -->
                                <td class="py-3.5 px-4">
                                    <div class="font-medium text-teks">{{ $produk->umkmProfile->nama_usaha ?? '-' }}</div>
                                    <div class="text-[11px] text-teks-redup">{{ $produk->umkmProfile->wilayah ?? '-' }}</div>
                                </td>

                                <!-- Kategori -->
                                <td class="py-3.5 px-4">
                                    <span class="px-2 py-0.5 rounded bg-surface-2 border border-line text-[11px] text-teks font-medium">
                                        {{ $produk->category->nama ?? '-' }}
                                    </span>
                                </td>

                                <!-- Harga & Stok -->
                                <td class="py-3.5 px-4 font-mono">
                                    <div class="font-semibold text-emas">Rp{{ number_format($produk->harga, 0, ',', '.') }}</div>
                                    <div class="text-[11px] text-teks-redup">Stok: {{ $produk->stok }} unit</div>
                                </td>

                                <!-- Status Publik -->
                                <td class="py-3.5 px-4 text-center">
                                    @if ($produk->is_active)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-950/70 text-emerald-300 border border-emerald-800/50">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 mr-1.5"></span>
                                            Aktif (Tayang)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-rose-950/70 text-rose-300 border border-rose-800/50">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-400 mr-1.5"></span>
                                            Nonaktif (Sembunyi)
                                        </span>
                                    @endif
                                </td>

                                <!-- Aksi Kurasi Toggle -->
                                <td class="py-3.5 px-4 text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        @if ($produk->is_active)
                                            <a href="{{ route('produk.show', $produk->slug) }}"
                                               target="_blank"
                                               title="Lihat halaman produk di katalog publik"
                                               class="p-1.5 rounded-lg bg-surface-2 hover:bg-line border border-line text-teks-redup hover:text-emas transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                                </svg>
                                            </a>
                                        @endif

                                        <form method="POST" action="{{ route('admin.produk.toggle', $produk->id) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            @if ($produk->is_active)
                                                <button type="submit"
                                                        onclick="return confirm('Apakah Anda yakin ingin menonaktifkan produk ini dari katalog publik?')"
                                                        class="px-2.5 py-1 rounded-lg bg-rose-950/50 hover:bg-rose-900/60 text-rose-200 border border-rose-800/50 text-xs font-medium transition-colors cursor-pointer">
                                                    Nonaktifkan
                                                </button>
                                            @else
                                                <button type="submit"
                                                        class="px-2.5 py-1 rounded-lg bg-emerald-950/50 hover:bg-emerald-900/60 text-emerald-200 border border-emerald-800/50 text-xs font-semibold transition-colors cursor-pointer">
                                                    Aktifkan
                                                </button>
                                            @endif
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginasi -->
            @if ($products->hasPages())
                <div class="p-4 border-t border-line bg-surface-2/30">
                    {{ $products->links() }}
                </div>
            @endif
        @endif
    </div>
</x-layouts.dashboard>
