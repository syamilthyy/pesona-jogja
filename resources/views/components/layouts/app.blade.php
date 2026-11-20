@props([
    'title' => null,
])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ? $title . ' — ' : '' }}{{ config('daerah.nama_platform', 'Pesona Jogja') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0F0D0C] text-[#F1E8D8] font-sans min-h-screen flex flex-col selection:bg-emas selection:text-[#0F0D0C]">

    <!-- Header / Navigasi Atas -->
    <header class="relative bg-surface border-b border-line z-30">
        <!-- Kawung background halus di header -->
        <x-ornamen.kawung-bg opacity="opacity-4" />

        <div class="relative max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20">
                <!-- Sisi Kiri: Logo & Nama Platform (Satu baris di ponsel, tagline disembunyikan) -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="group flex items-center space-x-2.5 sm:space-x-3 focus:outline-none focus:ring-2 focus:ring-emas focus:ring-offset-2 focus:ring-offset-bg rounded-lg p-1">
                        <!-- Icon Gunungan mini -->
                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg bg-surface-2 border border-line flex items-center justify-center group-hover:border-emas transition-colors shrink-0">
                            <x-ornamen.gunungan class="w-5 h-5 sm:w-6 sm:h-6 text-emas" />
                        </div>
                        <div class="leading-tight">
                            <span class="block text-base sm:text-xl font-serif font-bold text-emas tracking-wider whitespace-nowrap group-hover:text-teks transition-colors">
                                {{ config('daerah.nama_platform', 'Pesona Jogja') }}
                            </span>
                            <span class="hidden sm:block text-xs text-teks-redup tracking-wide">
                                Pasar Kurasi {{ config('daerah.daerah', 'D.I. Yogyakarta') }}
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Tengah: Menu Navigasi (Hanya Desktop) -->
                <nav class="hidden md:flex items-center space-x-8 text-sm font-medium">
                    <a href="{{ route('home') }}" class="text-teks hover:text-emas transition-colors {{ request()->routeIs('home') ? 'text-emas font-semibold' : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('produk.index') }}" class="text-teks-redup hover:text-emas transition-colors {{ request()->routeIs('produk.*') ? 'text-emas font-semibold' : '' }}">
                        Katalog Produk
                    </a>
                    <a href="{{ route('mitra') }}" class="text-teks-redup hover:text-emas transition-colors {{ request()->routeIs('mitra') ? 'text-emas font-semibold' : '' }}">
                        Jadi Mitra UMKM
                    </a>
                    @auth
                        @if (Auth::user()->isPembeli())
                            <a href="{{ route('pesanan.index') }}" class="text-teks-redup hover:text-emas transition-colors {{ request()->routeIs('pesanan.*') ? 'text-emas font-semibold' : '' }}">
                                Pesanan Saya
                            </a>
                            <a href="{{ route('alamat.index') }}" class="text-teks-redup hover:text-emas transition-colors {{ request()->routeIs('alamat.*') ? 'text-emas font-semibold' : '' }}">
                                Buku Alamat
                            </a>
                        @elseif (Auth::user()->isPenjual())
                            <a href="{{ route('penjual.dashboard') }}" class="text-teks-redup hover:text-emas transition-colors {{ request()->routeIs('penjual.*') ? 'text-emas font-semibold' : '' }}">
                                Dasbor Toko
                            </a>
                        @endif
                    @endauth
                </nav>

                <!-- Sisi Kanan: Keranjang & Masuk/Status Akun -->
                <div class="flex items-center space-x-2 sm:space-x-4">
                    <!-- Icon Keranjang -->
                    <a href="{{ route('keranjang.index') }}" aria-label="Keranjang Belanja" class="relative p-2 text-teks-redup hover:text-emas transition-colors focus:outline-none focus:ring-2 focus:ring-emas rounded-lg">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <span class="absolute top-1 right-1 w-4 h-4 bg-marun text-white text-[10px] font-bold rounded-full flex items-center justify-center">
                            {{ $cartCount ?? 0 }}
                        </span>
                    </a>

                    <!-- Status Autentikasi -->
                    @auth
                        <div class="flex items-center space-x-2 sm:space-x-3 pl-2 border-l border-line">
                            <div class="text-right">
                                <span class="hidden sm:block text-xs sm:text-sm font-medium text-teks truncate max-w-[120px]">{{ Auth::user()->name }}</span>
                                @php
                                    $roleBadgeClasses = match (Auth::user()->role) {
                                        'penjual' => 'bg-surface-2 text-emas border-emas/40',
                                        'admin' => 'bg-amber-950/60 text-amber-300 border-amber-600/50',
                                        'super_admin' => 'bg-marun/80 text-rose-200 border-rose-500/50',
                                        default => 'bg-surface-2 text-teks-redup border-line',
                                    };
                                @endphp
                                <span class="inline-block text-[10px] sm:text-[11px] px-2 py-0.5 rounded-full border {{ $roleBadgeClasses }} font-medium">
                                    {{ Auth::user()->role_label }}
                                </span>
                            </div>

                            <!-- Tombol Keluar -->
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit"
                                        class="px-2.5 sm:px-3 py-1.5 text-xs rounded-md bg-surface-2 hover:bg-line text-teks-redup hover:text-teks border border-line transition-all focus:outline-none focus:ring-2 focus:ring-emas cursor-pointer whitespace-nowrap">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @else
                        <!-- Hanya tombol Masuk sesuai SPEC.md -->
                        <div class="flex items-center pl-2 border-l border-line">
                            <a href="{{ route('login') }}" class="text-xs sm:text-sm bg-surface-2 hover:bg-line text-teks hover:text-emas border border-line font-medium px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-emas">
                                Masuk
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Notifikasi Pesan Flash -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-4">
        @if (session('success'))
            <div class="p-4 rounded-lg bg-emerald-950/80 border border-emerald-600/50 text-emerald-200 text-sm flex items-start space-x-3" role="alert">
                <svg class="w-5 h-5 text-emerald-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('warning'))
            <div class="p-4 rounded-lg bg-amber-950/80 border border-amber-600/50 text-amber-200 text-sm flex items-start space-x-3" role="alert">
                <svg class="w-5 h-5 text-amber-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span>{{ session('warning') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 rounded-lg bg-rose-950/80 border border-rose-600/50 text-rose-200 text-sm flex items-start space-x-3" role="alert">
                <svg class="w-5 h-5 text-rose-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif
    </div>

    <!-- Konten Halaman -->
    <main class="flex-grow">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="relative bg-surface border-t border-line mt-16 pt-12 pb-8 overflow-hidden">
        <!-- Kawung background halus di footer -->
        <x-ornamen.kawung-bg opacity="opacity-4" />

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-10">
                <!-- Kolom 1: Branding -->
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center space-x-3">
                        <x-ornamen.gunungan class="w-8 h-8 text-emas" />
                        <h2 class="text-2xl font-serif font-bold text-emas tracking-wider">
                            {{ config('daerah.nama_platform', 'Pesona Jogja') }}
                        </h2>
                    </div>
                    <p class="text-teks-redup text-sm leading-relaxed max-w-md">
                        Platform marketplace resmi kurasi produk unggulan UMKM {{ config('daerah.daerah', 'Daerah Istimewa Yogyakarta') }} bekerja sama dengan {{ config('daerah.dinas', 'Dinas Koperasi dan UMKM DIY') }}, didukung oleh {{ config('daerah.sponsor', 'Bank Pembangunan Daerah') }}.
                    </p>
                    <div class="inline-flex items-center space-x-2 text-xs text-emas-redup bg-surface-2 px-3 py-1.5 rounded border border-line">
                        <span class="w-2 h-2 rounded-full bg-emas"></span>
                        <span>Subsidi Ongkir {{ config('daerah.subsidi_persen', 50) }}% Ditanggung Pemerintah Daerah</span>
                    </div>
                </div>

                <!-- Kolom 2: Navigasi Cepat -->
                <div>
                    <h3 class="text-sm font-semibold text-teks tracking-wider uppercase mb-3">
                        Navigasi
                    </h3>
                    <ul class="space-y-2 text-sm text-teks-redup">
                        <li><a href="{{ route('home') }}" class="hover:text-emas transition-colors">Beranda</a></li>
                        <li><a href="{{ route('produk.index') }}" class="hover:text-emas transition-colors">Katalog UMKM</a></li>
                        <li><a href="{{ route('mitra') }}" class="hover:text-emas transition-colors">Jadi Mitra UMKM</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-emas transition-colors">Masuk ke Akun</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Kemitraan & Dukungan -->
                <div>
                    <h3 class="text-sm font-semibold text-teks tracking-wider uppercase mb-3">
                        Kemitraan
                    </h3>
                    <p class="text-xs text-teks-redup leading-relaxed mb-2">
                        Pembinaan & Kurasi Mutu:
                        <span class="block text-teks font-medium">{{ config('daerah.dinas', 'Dinas Koperasi dan UMKM DIY') }}</span>
                    </p>
                    <p class="text-xs text-teks-redup leading-relaxed">
                        Sponsor & Pembiayaan:
                        <span class="block text-teks font-medium">{{ config('daerah.sponsor', 'BPD DIY') }}</span>
                    </p>
                </div>
            </div>

            <!-- Pembatas ornamen -->
            <x-ornamen.pembatas class="max-w-md my-8" />

            <!-- Catatan Data Contoh & Hak Cipta -->
            <div class="flex flex-col sm:flex-row items-center justify-between text-xs text-teks-redup gap-4">
                <p>
                    &copy; {{ date('Y') }} {{ config('daerah.nama_platform') }}. Seluruh hak cipta dilindungi.
                </p>
                <div class="text-center sm:text-right text-emas-redup bg-surface-2/60 px-3 py-1 rounded border border-line">
                    <em>Perhatian: Seluruh data yang ditampilkan adalah data contoh untuk keperluan presentasi & purwarupa.</em>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
