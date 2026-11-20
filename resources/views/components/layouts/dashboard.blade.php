@props([
    'title' => null,
])
@php
    $currentUser = Auth::user();
    $currentRole = $currentUser->role ?? 'penjual';
    $areaTitle = match($currentRole) {
        'admin' => 'Admin Daerah',
        'super_admin' => 'Super Admin',
        default => 'Penjual',
    };
    $areaBadge = match($currentRole) {
        'admin' => 'Admin Dinas Daerah',
        'super_admin' => 'Super Admin Pusat',
        default => 'Area Penjual',
    };
    $homeRoute = match($currentRole) {
        'admin' => route('admin.dashboard'),
        'super_admin' => route('super.dashboard'),
        default => route('penjual.dashboard'),
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ? $title . ' — ' : '' }}Dasbor {{ $areaTitle }} — {{ config('daerah.nama_platform', 'Pesona Jogja') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0F0D0C] text-[#F1E8D8] font-sans min-h-screen flex flex-col selection:bg-emas selection:text-[#0F0D0C]">

    <!-- Navigasi Dasbor Multi-Role (Polos, Fungsional, Tanpa Ornamen) -->
    <header class="bg-surface border-b border-line sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Sisi Kiri: Branding Dasbor & Navigasi Utama -->
                <div class="flex items-center space-x-6 sm:space-x-8">
                    <a href="{{ $homeRoute }}" class="flex items-center space-x-2.5 focus:outline-none focus:ring-2 focus:ring-emas rounded-lg">
                        <span class="text-lg font-serif font-bold text-emas tracking-wider">
                            {{ config('daerah.nama_platform', 'Pesona Jogja') }}
                        </span>
                        <span class="hidden sm:inline-block text-[11px] px-2 py-0.5 rounded bg-surface-2 border border-line text-teks-redup font-mono">
                            {{ $areaBadge }}
                        </span>
                    </a>

                    <!-- Navigasi Menu Desktop -->
                    <nav class="hidden md:flex items-center space-x-6 text-sm font-medium">
                        @if ($currentRole === 'admin')
                            <a href="{{ route('admin.dashboard') }}"
                               class="py-2 transition-colors {{ request()->routeIs('admin.dashboard') ? 'text-emas border-b-2 border-emas font-semibold' : 'text-teks-redup hover:text-teks' }}">
                                Dasbor
                            </a>
                            <a href="{{ route('admin.umkm.index') }}"
                               class="py-2 transition-colors {{ request()->routeIs('admin.umkm.*') ? 'text-emas border-b-2 border-emas font-semibold' : 'text-teks-redup hover:text-teks' }}">
                                Daftar UMKM
                            </a>
                            <a href="{{ route('admin.produk.index') }}"
                               class="py-2 transition-colors {{ request()->routeIs('admin.produk.*') ? 'text-emas border-b-2 border-emas font-semibold' : 'text-teks-redup hover:text-teks' }}">
                                Kurasi Produk
                            </a>
                            <a href="{{ route('admin.pesanan.index') }}"
                               class="py-2 transition-colors {{ request()->routeIs('admin.pesanan.*') ? 'text-emas border-b-2 border-emas font-semibold' : 'text-teks-redup hover:text-teks' }}">
                                Daftar Pesanan
                            </a>
                            <a href="{{ route('admin.kategori.index') }}"
                               class="py-2 transition-colors {{ request()->routeIs('admin.kategori.*') ? 'text-emas border-b-2 border-emas font-semibold' : 'text-teks-redup hover:text-teks' }}">
                                Kelola Kategori
                            </a>
                        @elseif ($currentRole === 'super_admin')
                            <a href="{{ route('super.dashboard') }}"
                               class="py-2 transition-colors {{ request()->routeIs('super.dashboard') ? 'text-emas border-b-2 border-emas font-semibold' : 'text-teks-redup hover:text-teks' }}">
                                Dasbor Pusat
                            </a>
                            <a href="{{ route('super.pengguna.index') }}"
                               class="py-2 transition-colors {{ request()->routeIs('super.pengguna.*') ? 'text-emas border-b-2 border-emas font-semibold' : 'text-teks-redup hover:text-teks' }}">
                                Kelola Pengguna
                            </a>
                            <a href="{{ route('super.daerah.index') }}"
                               class="py-2 transition-colors {{ request()->routeIs('super.daerah.*') ? 'text-emas border-b-2 border-emas font-semibold' : 'text-teks-redup hover:text-teks' }}">
                                Daerah Mitra
                            </a>
                        @else
                            <a href="{{ route('penjual.dashboard') }}"
                               class="py-2 transition-colors {{ request()->routeIs('penjual.dashboard') ? 'text-emas border-b-2 border-emas font-semibold' : 'text-teks-redup hover:text-teks' }}">
                                Dasbor
                            </a>
                            <a href="{{ route('penjual.produk.index') }}"
                               class="py-2 transition-colors {{ request()->routeIs('penjual.produk.*') ? 'text-emas border-b-2 border-emas font-semibold' : 'text-teks-redup hover:text-teks' }}">
                                Produk Saya
                            </a>
                            <a href="{{ route('penjual.pesanan.index') }}"
                               class="py-2 transition-colors {{ request()->routeIs('penjual.pesanan.*') ? 'text-emas border-b-2 border-emas font-semibold' : 'text-teks-redup hover:text-teks' }}">
                                Pesanan Masuk
                            </a>
                            <a href="{{ route('penjual.profil.index') }}"
                               class="py-2 transition-colors {{ request()->routeIs('penjual.profil.*') ? 'text-emas border-b-2 border-emas font-semibold' : 'text-teks-redup hover:text-teks' }}">
                                Profil UMKM
                            </a>
                        @endif
                    </nav>
                </div>

                <!-- Sisi Kanan: Info Akun & Aksi -->
                <div class="flex items-center space-x-3 sm:space-x-4">
                    <a href="{{ route('produk.index') }}"
                       class="hidden lg:inline-flex items-center text-xs text-teks-redup hover:text-emas transition-colors border border-line px-2.5 py-1.5 rounded-lg bg-surface-2">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                        Lihat Katalog Publik
                    </a>

                    @auth
                        <div class="flex items-center space-x-3 pl-3 border-l border-line">
                            <div class="text-right">
                                <span class="block text-xs sm:text-sm font-medium text-teks truncate max-w-[140px]">
                                    {{ $currentUser->umkmProfile->nama_usaha ?? $currentUser->name }}
                                </span>
                                <span class="inline-block text-[10px] text-emas font-mono">
                                    {{ $currentUser->role_label }}
                                </span>
                            </div>

                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit"
                                        class="px-2.5 py-1.5 text-xs rounded-lg bg-surface-2 hover:bg-line text-teks-redup hover:text-teks border border-line transition-all focus:outline-none focus:ring-2 focus:ring-emas cursor-pointer">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @endauth
                </div>
            </div>

            <!-- Navigasi Menu Mobile (Scroll Horizontal) -->
            <div class="md:hidden flex items-center space-x-4 py-2.5 border-t border-line overflow-x-auto text-xs whitespace-nowrap">
                @if ($currentRole === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="px-3 py-1.5 rounded-md transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-emas text-bg font-semibold' : 'text-teks-redup bg-surface-2' }}">
                        Dasbor
                    </a>
                    <a href="{{ route('admin.umkm.index') }}"
                       class="px-3 py-1.5 rounded-md transition-colors {{ request()->routeIs('admin.umkm.*') ? 'bg-emas text-bg font-semibold' : 'text-teks-redup bg-surface-2' }}">
                        Daftar UMKM
                    </a>
                    <a href="{{ route('admin.produk.index') }}"
                       class="px-3 py-1.5 rounded-md transition-colors {{ request()->routeIs('admin.produk.*') ? 'bg-emas text-bg font-semibold' : 'text-teks-redup bg-surface-2' }}">
                        Kurasi Produk
                    </a>
                    <a href="{{ route('admin.pesanan.index') }}"
                       class="px-3 py-1.5 rounded-md transition-colors {{ request()->routeIs('admin.pesanan.*') ? 'bg-emas text-bg font-semibold' : 'text-teks-redup bg-surface-2' }}">
                        Daftar Pesanan
                    </a>
                    <a href="{{ route('admin.kategori.index') }}"
                       class="px-3 py-1.5 rounded-md transition-colors {{ request()->routeIs('admin.kategori.*') ? 'bg-emas text-bg font-semibold' : 'text-teks-redup bg-surface-2' }}">
                        Kelola Kategori
                    </a>
                @elseif ($currentRole === 'super_admin')
                    <a href="{{ route('super.dashboard') }}"
                       class="px-3 py-1.5 rounded-md transition-colors {{ request()->routeIs('super.dashboard') ? 'bg-emas text-bg font-semibold' : 'text-teks-redup bg-surface-2' }}">
                        Dasbor Pusat
                    </a>
                    <a href="{{ route('super.pengguna.index') }}"
                       class="px-3 py-1.5 rounded-md transition-colors {{ request()->routeIs('super.pengguna.*') ? 'bg-emas text-bg font-semibold' : 'text-teks-redup bg-surface-2' }}">
                        Kelola Pengguna
                    </a>
                    <a href="{{ route('super.daerah.index') }}"
                       class="px-3 py-1.5 rounded-md transition-colors {{ request()->routeIs('super.daerah.*') ? 'bg-emas text-bg font-semibold' : 'text-teks-redup bg-surface-2' }}">
                        Daerah Mitra
                    </a>
                @else
                    <a href="{{ route('penjual.dashboard') }}"
                       class="px-3 py-1.5 rounded-md transition-colors {{ request()->routeIs('penjual.dashboard') ? 'bg-emas text-bg font-semibold' : 'text-teks-redup bg-surface-2' }}">
                        Dasbor
                    </a>
                    <a href="{{ route('penjual.produk.index') }}"
                       class="px-3 py-1.5 rounded-md transition-colors {{ request()->routeIs('penjual.produk.*') ? 'bg-emas text-bg font-semibold' : 'text-teks-redup bg-surface-2' }}">
                        Produk Saya
                    </a>
                    <a href="{{ route('penjual.pesanan.index') }}"
                       class="px-3 py-1.5 rounded-md transition-colors {{ request()->routeIs('penjual.pesanan.*') ? 'bg-emas text-bg font-semibold' : 'text-teks-redup bg-surface-2' }}">
                        Pesanan Masuk
                    </a>
                    <a href="{{ route('penjual.profil.index') }}"
                       class="px-3 py-1.5 rounded-md transition-colors {{ request()->routeIs('penjual.profil.*') ? 'bg-emas text-bg font-semibold' : 'text-teks-redup bg-surface-2' }}">
                        Profil UMKM
                    </a>
                @endif
            </div>
        </div>
    </header>

    <!-- Notifikasi Pesan Flash -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-4">
        @if (session('success'))
            <div class="p-4 rounded-lg bg-emerald-950/80 border border-emerald-600/50 text-emerald-200 text-sm flex items-start space-x-3 mb-4" role="alert">
                <svg class="w-5 h-5 text-emerald-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 rounded-lg bg-rose-950/80 border border-rose-600/50 text-rose-200 text-sm flex items-start space-x-3 mb-4" role="alert">
                <svg class="w-5 h-5 text-rose-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if (session('info'))
            <div class="p-4 rounded-lg bg-sky-950/80 border border-sky-600/50 text-sky-200 text-sm flex items-start space-x-3 mb-4" role="alert">
                <svg class="w-5 h-5 text-sky-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('info') }}</span>
            </div>
        @endif
    </div>

    <!-- Konten Utama Dasbor -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-6 sm:py-8">
        {{ $slot }}
    </main>

    <!-- Footer Dasbor (Polos & Bersih Sesuai Role) -->
    <footer class="bg-surface border-t border-line py-6 text-center text-xs text-teks-redup">
        <div class="max-w-7xl mx-auto px-4">
            @if ($currentRole === 'admin')
                <p>&copy; {{ date('Y') }} {{ config('daerah.nama_platform', 'Pesona Jogja') }} &bull; Pengawasan & Kurasi UMKM Daerah ({{ config('daerah.dinas') }})</p>
            @elseif ($currentRole === 'super_admin')
                <p>&copy; {{ date('Y') }} {{ config('daerah.nama_platform', 'Pesona Jogja') }} &bull; Pengelolaan Pusat Multi-Daerah Platform</p>
            @else
                <p>&copy; {{ date('Y') }} {{ config('daerah.nama_platform', 'Pesona Jogja') }} &bull; Area Dasbor Pengelolaan Penjual UMKM</p>
            @endif
        </div>
    </footer>

</body>
</html>
