<x-layouts.dashboard title="Daftar UMKM Terdaftar">
    <!-- Header Section -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-line pb-6">
        <div>
            <div class="flex items-center space-x-2 text-xs text-teks-redup mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-emas transition-colors">Dasbor</a>
                <span>&bull;</span>
                <span class="text-emas">Daftar UMKM</span>
            </div>
            <h1 class="text-2xl font-serif font-bold text-emas">
                Profil UMKM Binaan Daerah
            </h1>
            <p class="text-xs sm:text-sm text-teks-redup mt-1">
                Daftar pelaku usaha mikro, kecil, dan menengah yang terdaftar dan terkurasi oleh {{ config('daerah.dinas') }}.
            </p>
        </div>

        <!-- Pencarian UMKM -->
        <form method="GET" action="{{ route('admin.umkm.index') }}" class="flex items-center gap-2">
            <div class="relative w-full sm:w-64">
                <input type="text"
                       name="q"
                       value="{{ $search ?? '' }}"
                       placeholder="Cari nama UMKM / wilayah..."
                       class="w-full pl-9 pr-3 py-1.5 bg-surface-2 border border-line rounded-lg text-xs text-teks placeholder-teks-redup focus:outline-none focus:border-emas transition-colors">
                <svg class="w-4 h-4 text-teks-redup absolute left-2.5 top-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <button type="submit"
                    class="px-3 py-1.5 bg-emas text-bg text-xs font-semibold rounded-lg hover:bg-[#c2963d] transition-all">
                Cari
            </button>
            @if ($search)
                <a href="{{ route('admin.umkm.index') }}"
                   class="px-2.5 py-1.5 bg-surface-2 text-teks-redup hover:text-teks text-xs rounded-lg border border-line transition-all">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Tabel Daftar Profil UMKM -->
    <div class="bg-surface border border-line rounded-xl overflow-hidden shadow">
        @if ($umkms->isEmpty())
            <div class="p-12 text-center text-teks-redup text-sm">
                Tidak ada data UMKM yang cocok dengan pencarian.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-surface-2/60 text-teks-redup border-b border-line text-[11px] uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4 font-semibold">Nama Usaha</th>
                            <th class="py-3 px-4 font-semibold">Wilayah</th>
                            <th class="py-3 px-4 font-semibold">Pemilik / Kontak</th>
                            <th class="py-3 px-4 font-semibold text-center">Koleksi Produk</th>
                            <th class="py-3 px-4 font-semibold text-center">Kurasi Dinas</th>
                            <th class="py-3 px-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line/60 text-teks">
                        @foreach ($umkms as $umkm)
                            <tr class="hover:bg-surface-2/40 transition-colors">
                                <!-- Nama Usaha & Logo -->
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-9 h-9 rounded-lg bg-surface-2 border border-line flex items-center justify-center shrink-0 overflow-hidden">
                                            @if ($umkm->logo_url)
                                                <img src="{{ $umkm->logo_url }}" alt="" class="w-full h-full object-cover">
                                            @else
                                                <span class="text-xs font-serif font-bold text-emas">
                                                    {{ Str::upper(Str::substr($umkm->nama_usaha, 0, 2)) }}
                                                </span>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-semibold text-sm text-teks">{{ $umkm->nama_usaha }}</div>
                                            <div class="text-[11px] text-teks-redup truncate max-w-xs">{{ Str::limit($umkm->deskripsi, 60) }}</div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Wilayah -->
                                <td class="py-3.5 px-4 font-medium text-teks-redup">
                                    <span class="inline-flex items-center text-xs text-teks">
                                        <svg class="w-3.5 h-3.5 mr-1 text-emas shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        {{ $umkm->wilayah }}
                                    </span>
                                </td>

                                <!-- Pemilik & Kontak -->
                                <td class="py-3.5 px-4">
                                    <div class="font-medium text-teks">{{ $umkm->user->name ?? '-' }}</div>
                                    <div class="text-[11px] text-teks-redup">{{ $umkm->user->email ?? '-' }}</div>
                                    @if ($umkm->user->phone)
                                        <div class="text-[11px] text-teks-redup font-mono">{{ $umkm->user->phone }}</div>
                                    @endif
                                </td>

                                <!-- Jumlah Produk -->
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-2.5 py-1 rounded bg-surface-2 border border-line text-xs font-mono font-medium text-emas">
                                        {{ $umkm->products_count }} Produk
                                    </span>
                                </td>

                                <!-- Status Kurasi -->
                                <td class="py-3.5 px-4 text-center">
                                    @if ($umkm->is_curated)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-950/60 text-emerald-300 border border-emerald-800/40">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Terkurasi Resmi
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-950/60 text-amber-300 border border-amber-800/40">
                                            Peninjauan
                                        </span>
                                    @endif
                                </td>

                                <!-- Aksi -->
                                <td class="py-3.5 px-4 text-right">
                                    <a href="{{ route('umkm.show', $umkm->id) }}"
                                       target="_blank"
                                       class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-surface-2 hover:bg-line border border-line text-xs text-teks transition-colors">
                                        <span>Lihat Profil Publik</span>
                                        <svg class="w-3 h-3 ml-1 text-teks-redup" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginasi -->
            @if ($umkms->hasPages())
                <div class="p-4 border-t border-line bg-surface-2/30">
                    {{ $umkms->links() }}
                </div>
            @endif
        @endif
    </div>
</x-layouts.dashboard>
