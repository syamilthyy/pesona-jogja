<x-layouts.app title="Masuk ke Akun">
    <div class="relative min-h-[calc(100vh-18rem)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 overflow-hidden">
        <!-- Kawung background -->
        <x-ornamen.kawung-bg opacity="opacity-5" />

        <div class="relative w-full max-w-md z-10">
            <!-- Bingkai Kotak Form dengan Ornamen Gapura di Atas -->
            <div class="text-center mb-6">
                <div class="flex justify-center mb-3">
                    <x-ornamen.gapura class="w-24 h-auto text-emas" />
                </div>
                <h1 class="text-3xl font-serif font-bold text-emas tracking-wide">
                    Masuk ke Akun
                </h1>
                <p class="mt-2 text-sm text-teks-redup">
                    Silakan masukkan email dan kata sandi Anda untuk melanjutkan
                </p>
            </div>

            <!-- Kartu Form -->
            <div class="relative bg-surface border border-line rounded-xl p-8 shadow-2xl backdrop-blur-sm">
                <!-- Aksen Sudut Ornamen -->
                <div class="absolute top-2 left-2">
                    <x-ornamen.sudut position="top-left" class="w-5 h-5 text-emas" />
                </div>
                <div class="absolute top-2 right-2">
                    <x-ornamen.sudut position="top-right" class="w-5 h-5 text-emas" />
                </div>
                <div class="absolute bottom-2 left-2">
                    <x-ornamen.sudut position="bottom-left" class="w-5 h-5 text-emas" />
                </div>
                <div class="absolute bottom-2 right-2">
                    <x-ornamen.sudut position="bottom-right" class="w-5 h-5 text-emas" />
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email Input -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-teks mb-1.5">
                            Alamat Email
                        </label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="email"
                               placeholder="nama@domain.com"
                               class="w-full px-4 py-2.5 rounded-lg bg-surface-2 border @error('email') border-rose-500 @else border-line @enderror text-teks placeholder-teks-redup/50 focus:outline-none focus:ring-2 focus:ring-emas focus:border-emas text-sm transition-colors" />
                        @error('email')
                            <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Input -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-teks mb-1.5">
                            Kata Sandi
                        </label>
                        <input type="password"
                               id="password"
                               name="password"
                               required
                               autocomplete="current-password"
                               placeholder="••••••••"
                               class="w-full px-4 py-2.5 rounded-lg bg-surface-2 border @error('password') border-rose-500 @else border-line @enderror text-teks placeholder-teks-redup/50 focus:outline-none focus:ring-2 focus:ring-emas focus:border-emas text-sm transition-colors" />
                        @error('password')
                            <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Ingat Saya -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox"
                                   name="remember"
                                   value="1"
                                   class="w-4 h-4 rounded bg-surface-2 border-line text-emas focus:ring-emas focus:ring-offset-bg" />
                            <span class="text-xs text-teks-redup select-none">Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <!-- Tombol Masuk -->
                    <div>
                        <button type="submit"
                                class="w-full py-3 px-4 rounded-lg bg-emas hover:bg-emas-redup text-[#0F0D0C] font-semibold text-sm tracking-wide transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-emas focus:ring-offset-2 focus:ring-offset-bg shadow-md cursor-pointer">
                            Masuk ke Akun
                        </button>
                    </div>
                </form>

                <!-- Link ke Pendaftaran -->
                <div class="mt-6 pt-6 border-t border-line text-center">
                    <p class="text-xs text-teks-redup">
                        Belum memiliki akun?
                        <a href="{{ route('register') }}" class="text-emas hover:underline font-medium ml-1">
                            Daftar sebagai pembeli baru
                        </a>
                    </p>
                </div>
            </div>

            <!-- Petunjuk Akun Uji Coba Dev (Khusus Lokal) -->
            <div class="mt-6 p-4 rounded-lg bg-surface-2 border border-line text-xs space-y-2">
                <span class="font-semibold text-emas block">Akun Uji Coba Demo (Lokal):</span>
                <div class="grid grid-cols-2 gap-2 text-teks-redup">
                    <div>
                        <span class="text-teks block font-medium">Pembeli:</span>
                        pembeli@pesonajogja.test
                    </div>
                    <div>
                        <span class="text-teks block font-medium">Penjual:</span>
                        penjual@pesonajogja.test
                    </div>
                    <div>
                        <span class="text-teks block font-medium">Admin Dinas:</span>
                        admin@pesonajogja.test
                    </div>
                    <div>
                        <span class="text-teks block font-medium">Super Admin:</span>
                        super@pesonajogja.test
                    </div>
                </div>
                <p class="text-teks-redup/70 pt-1 border-t border-line text-[11px]">
                    Kata sandi untuk semua akun dev: <code class="text-emas font-mono">password</code>
                </p>
            </div>
        </div>
    </div>
</x-layouts.app>
