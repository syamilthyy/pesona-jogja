<x-layouts.dashboard title="Kelola Pengguna & Role">
    <!-- Header Section -->
    <div class="mb-6 border-b border-line pb-6">
        <div class="flex items-center space-x-2 text-xs text-teks-redup mb-1">
            <a href="{{ route('super.dashboard') }}" class="hover:text-emas transition-colors">Dasbor Pusat</a>
            <span>&bull;</span>
            <span class="text-emas">Kelola Pengguna</span>
        </div>
        <h1 class="text-2xl font-serif font-bold text-emas">
            Kelola Pengguna & Hak Akses
        </h1>
        <p class="text-xs sm:text-sm text-teks-redup mt-1 max-w-2xl">
            Atur peran (role) seluruh akun pengguna pada platform. Anda dapat menaikkan atau menurunkan peran pembeli, penjual, dan admin daerah.
        </p>
    </div>

    <!-- Kotak Info Keamanan Pengawasan -->
    <div class="mb-6 p-4 rounded-xl bg-surface border border-line flex items-start space-x-3 text-xs text-teks-redup">
        <svg class="w-5 h-5 text-emas shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        <div>
            <strong class="text-teks block font-medium">Proteksi Keamanan Super Admin:</strong>
            Untuk menjaga stabilitas akses, sistem secara otomatis menolak percobaan penurunan role pada akun yang sedang Anda gunakan saat ini.
        </div>
    </div>

    <!-- Filter & Pencarian Bar -->
    <div class="bg-surface border border-line rounded-xl p-4 mb-6 shadow">
        <form method="GET" action="{{ route('super.pengguna.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <!-- Pencarian -->
            <div>
                <label class="block text-[11px] font-medium text-teks-redup mb-1">Cari Nama, Email, Telepon</label>
                <input type="text"
                       name="q"
                       value="{{ $search ?? '' }}"
                       placeholder="Nama atau email pengguna..."
                       class="w-full px-3 py-1.5 bg-surface-2 border border-line rounded-lg text-xs text-teks placeholder-teks-redup focus:outline-none focus:border-emas transition-colors">
            </div>

            <!-- Filter Role -->
            <div>
                <label class="block text-[11px] font-medium text-teks-redup mb-1">Filter Peran (Role)</label>
                <select name="role"
                        class="w-full px-3 py-1.5 bg-surface-2 border border-line rounded-lg text-xs text-teks focus:outline-none focus:border-emas transition-colors">
                    <option value="">Semua Role</option>
                    <option value="pembeli" {{ ($role === 'pembeli') ? 'selected' : '' }}>Pembeli</option>
                    <option value="penjual" {{ ($role === 'penjual') ? 'selected' : '' }}>Penjual UMKM</option>
                    <option value="admin" {{ ($role === 'admin') ? 'selected' : '' }}>Admin Daerah (Dinas)</option>
                    <option value="super_admin" {{ ($role === 'super_admin') ? 'selected' : '' }}>Super Admin Platform</option>
                </select>
            </div>

            <!-- Tombol Filter -->
            <div class="flex items-end space-x-2">
                <button type="submit"
                        class="flex-1 py-1.5 bg-emas text-bg text-xs font-semibold rounded-lg hover:bg-[#c2963d] transition-all">
                    Terapkan Filter
                </button>
                @if ($search || $role)
                    <a href="{{ route('super.pengguna.index') }}"
                       class="px-3 py-1.5 bg-surface-2 text-teks-redup hover:text-teks text-xs rounded-lg border border-line transition-all">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Pengguna -->
    <div class="bg-surface border border-line rounded-xl overflow-hidden shadow">
        @if ($users->isEmpty())
            <div class="p-12 text-center text-teks-redup text-sm">
                Tidak ada pengguna yang cocok dengan kriteria pencarian.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-surface-2/60 text-teks-redup border-b border-line text-[11px] uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4 font-semibold">Pengguna & Kontak</th>
                            <th class="py-3 px-4 font-semibold">Profil UMKM</th>
                            <th class="py-3 px-4 font-semibold">Terdaftar Sejak</th>
                            <th class="py-3 px-4 font-semibold text-center">Role Saat Ini</th>
                            <th class="py-3 px-4 font-semibold text-right">Ubah Hak Akses</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line/60 text-teks">
                        @foreach ($users as $user)
                            <tr class="hover:bg-surface-2/40 transition-colors {{ Auth::id() === $user->id ? 'bg-emas/5' : '' }}">
                                <!-- Pengguna & Kontak -->
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-sm text-teks flex items-center space-x-2">
                                        <span>{{ $user->name }}</span>
                                        @if (Auth::id() === $user->id)
                                            <span class="px-1.5 py-0.5 rounded text-[10px] bg-emas/20 text-emas font-mono font-normal">
                                                (Akun Anda)
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-teks-redup">{{ $user->email }}</div>
                                    @if ($user->phone)
                                        <div class="text-[10px] text-teks-redup font-mono">{{ $user->phone }}</div>
                                    @endif
                                </td>

                                <!-- Profil UMKM -->
                                <td class="py-3.5 px-4">
                                    @if ($user->umkmProfile)
                                        <div class="font-medium text-teks">{{ $user->umkmProfile->nama_usaha }}</div>
                                        <div class="text-[11px] text-teks-redup">{{ $user->umkmProfile->wilayah }}</div>
                                    @else
                                        <span class="text-teks-redup italic">-</span>
                                    @endif
                                </td>

                                <!-- Terdaftar Sejak -->
                                <td class="py-3.5 px-4 text-teks-redup font-mono text-[11px]">
                                    {{ $user->created_at->format('d M Y') }}
                                </td>

                                <!-- Role Saat Ini -->
                                <td class="py-3.5 px-4 text-center">
                                    @php
                                        $roleBadge = match($user->role) {
                                            'super_admin' => 'bg-rose-950/60 text-rose-300 border-rose-800/40',
                                            'admin' => 'bg-amber-950/60 text-amber-300 border-amber-800/40',
                                            'penjual' => 'bg-emerald-950/60 text-emerald-300 border-emerald-800/40',
                                            default => 'bg-surface-2 text-teks border-line',
                                        };
                                    @endphp
                                    <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $roleBadge }}">
                                        {{ $user->role_label }}
                                    </span>
                                </td>

                                <!-- Form Ubah Role -->
                                <td class="py-3.5 px-4 text-right">
                                    <form method="POST" action="{{ route('super.pengguna.update-role', $user->id) }}" class="inline-flex items-center space-x-1.5">
                                        @csrf
                                        @method('PATCH')

                                        <select name="role"
                                                class="px-2 py-1 bg-surface-2 border border-line rounded-lg text-xs text-teks focus:outline-none focus:border-emas">
                                            <option value="pembeli" {{ $user->role === 'pembeli' ? 'selected' : '' }}>Pembeli</option>
                                            <option value="penjual" {{ $user->role === 'penjual' ? 'selected' : '' }}>Penjual</option>
                                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin Daerah</option>
                                            <option value="super_admin" {{ $user->role === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                                        </select>

                                        <button type="submit"
                                                onclick="return confirm('Apakah Anda yakin ingin memperbarui hak akses untuk {{ $user->name }}?')"
                                                class="px-2.5 py-1 bg-emas text-bg font-semibold rounded-lg hover:bg-[#c2963d] text-xs transition-colors cursor-pointer">
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Paginasi -->
            @if ($users->hasPages())
                <div class="p-4 border-t border-line bg-surface-2/30">
                    {{ $users->links() }}
                </div>
            @endif
        @endif
    </div>
</x-layouts.dashboard>
