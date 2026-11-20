<x-layouts.dashboard title="Daftar Produk Saya">
    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-line mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-serif font-bold text-emas tracking-tight">
                Kelola Produk Saya
            </h1>
            <p class="text-xs sm:text-sm text-teks-redup mt-1">
                Daftar seluruh karya dan produk kerajinan/kuliner milik <strong>{{ $umkm->nama_usaha }}</strong>
            </p>
        </div>
        <div>
            <a href="{{ route('penjual.produk.create') }}"
               class="px-4 py-2 bg-emas hover:bg-emas/90 text-bg text-xs sm:text-sm font-semibold rounded-lg transition-colors flex items-center space-x-2 cursor-pointer shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Produk Baru</span>
            </a>
        </div>
    </div>

    <!-- Filter & Pencarian -->
    <div class="bg-surface border border-line rounded-xl p-4 mb-6 shadow-sm">
        <form method="GET" action="{{ route('penjual.produk.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-grow">
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="Cari nama produk..."
                       class="w-full px-3.5 py-2 rounded-lg bg-surface-2 border border-line text-teks text-xs sm:text-sm focus:border-emas focus:ring-1 focus:ring-emas focus:outline-none transition-colors">
            </div>
            <div class="sm:w-48">
                <select name="kategori"
                        class="w-full px-3.5 py-2 rounded-lg bg-surface-2 border border-line text-teks text-xs sm:text-sm focus:border-emas focus:ring-1 focus:ring-emas focus:outline-none transition-colors">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->slug }}" {{ request('kategori') === $cat->slug ? 'selected' : '' }}>
                            {{ $cat->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center space-x-2">
                <button type="submit"
                        class="px-4 py-2 bg-surface-2 hover:bg-line border border-line text-teks text-xs sm:text-sm font-medium rounded-lg transition-colors cursor-pointer">
                    Cari
                </button>
                @if (request()->hasAny(['q', 'kategori']))
                    <a href="{{ route('penjual.produk.index') }}"
                       class="px-3 py-2 text-xs text-teks-redup hover:text-rose-300 transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Produk -->
    <div class="bg-surface border border-line rounded-xl overflow-hidden shadow-sm">
        @if ($products->isEmpty())
            <div class="p-12 text-center">
                <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-surface-2 border border-line flex items-center justify-center text-teks-redup">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-teks">Tidak ada produk ditemukan</h3>
                <p class="text-xs text-teks-redup mt-1">Mulai menambahkan produk karya UMKM Anda sekarang.</p>
                <div class="mt-4">
                    <a href="{{ route('penjual.produk.create') }}" class="px-4 py-2 bg-emas text-bg text-xs font-semibold rounded-lg hover:bg-emas/90 inline-block transition-colors">
                        Tambah Produk Sekarang
                    </a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-surface-2 text-teks-redup uppercase text-[11px] tracking-wider border-b border-line">
                        <tr>
                            <th class="py-3 px-4 font-semibold">Produk</th>
                            <th class="py-3 px-4 font-semibold">Kategori</th>
                            <th class="py-3 px-4 font-semibold">Harga</th>
                            <th class="py-3 px-4 font-semibold">Stok</th>
                            <th class="py-3 px-4 font-semibold">Berat</th>
                            <th class="py-3 px-4 font-semibold">Status</th>
                            <th class="py-3 px-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($products as $p)
                            <tr class="hover:bg-surface-2/50 transition-colors">
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-12 h-12 rounded-lg bg-surface-2 border border-line overflow-hidden shrink-0 flex items-center justify-center">
                                            @if ($p->foto_url)
                                                <img src="{{ $p->foto_url }}" alt="{{ $p->nama }}" class="w-full h-full object-cover">
                                            @else
                                                <span class="text-[10px] text-teks-redup text-center px-1">Tanpa Foto</span>
                                            @endif
                                        </div>
                                        <div>
                                            <a href="{{ route('produk.show', $p->slug) }}" target="_blank" class="font-medium text-teks hover:text-emas transition-colors line-clamp-1">
                                                {{ $p->nama }}
                                            </a>
                                            <span class="text-[11px] text-teks-redup font-mono block mt-0.5">
                                                {{ $p->slug }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-teks-redup">
                                    {{ $p->category->nama ?? '-' }}
                                </td>
                                <td class="py-3.5 px-4 font-mono font-medium text-emas">
                                    @rupiah($p->harga)
                                </td>
                                <td class="py-3.5 px-4 font-mono">
                                    <span class="{{ $p->stok <= 5 ? 'text-rose-400 font-bold' : 'text-teks' }}">
                                        {{ $p->stok }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-teks-redup">
                                    {{ $p->berat_gram }} g
                                </td>
                                <td class="py-3.5 px-4">
                                    @if ($p->is_active)
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-emerald-950/60 text-emerald-300 border border-emerald-600/40">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-surface-2 text-teks-redup border border-line">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('penjual.produk.edit', $p->id) }}"
                                           class="px-2.5 py-1.5 rounded-lg bg-surface-2 hover:bg-line border border-line text-xs text-teks hover:text-emas font-medium transition-colors">
                                            Ubah
                                        </a>
                                        <form method="POST" action="{{ route('penjual.produk.destroy', $p->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 rounded-lg bg-marun/60 hover:bg-marun border border-rose-800 text-xs text-rose-200 font-medium transition-colors cursor-pointer">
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

            @if ($products->hasPages())
                <div class="p-4 border-t border-line">
                    {{ $products->links() }}
                </div>
            @endif
        @endif
    </div>
</x-layouts.dashboard>
