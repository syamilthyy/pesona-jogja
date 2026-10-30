<x-layouts.app title="Daftar Pembeli Baru">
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
                    Daftar Pembeli Baru
                </h1>
                <p class="mt-2 text-sm text-teks-redup">
                    Buat akun pembeli untuk menikmati produk UMKM dengan subsidi ongkir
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

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <!-- Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-teks mb-1.5">
                            Nama Lengkap
                        </label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               autofocus
                               autocomplete="name"
                               placeholder="Nama sesuai KTP/identitas"
                               class="w-full px-4 py-2.5 rounded-lg bg-surface-2 border @error('name') border-rose-500 @else border-line @enderror text-teks placeholder-teks-redup/50 focus:outline-none focus:ring-2 focus:ring-emas focus:border-emas text-sm transition-colors" />
                        @error('name')
                            <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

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
                               autocomplete="email"
                               placeholder="nama@domain.com"
                               class="w-full px-4 py-2.5 rounded-lg bg-surface-2 border @error('email') border-rose-500 @else border-line @enderror text-teks placeholder-teks-redup/50 focus:outline-none focus:ring-2 focus:ring-emas focus:border-emas text-sm transition-colors" />
                        @error('email')
                            <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nomor Telepon (Opsional) -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-teks mb-1.5">
                            Nomor Telepon / WhatsApp <span class="text-xs text-teks-redup font-normal">(opsional)</span>
                        </label>
                        <input type="tel"
                               id="phone"
                               name="phone"
                               value="{{ old('phone') }}"
                               autocomplete="tel"
                               placeholder="081234567890"
                               class="w-full px-4 py-2.5 rounded-lg bg-surface-2 border @error('phone') border-rose-500 @else border-line @enderror text-teks placeholder-teks-redup/50 focus:outline-none focus:ring-2 focus:ring-emas focus:border-emas text-sm transition-colors" />
                        @error('phone')
                            <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Input -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-teks mb-1.5">
                            Kata Sandi <span class="text-xs text-teks-redup font-normal">(minimal 8 karakter)</span>
                        </label>
                        <input type="password"
                               id="password"
                               name="password"
                               required
                               autocomplete="new-password"
                               placeholder="••••••••"
                               class="w-full px-4 py-2.5 rounded-lg bg-surface-2 border @error('password') border-rose-500 @else border-line @enderror text-teks placeholder-teks-redup/50 focus:outline-none focus:ring-2 focus:ring-emas focus:border-emas text-sm transition-colors" />
                        @error('password')
                            <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Konfirmasi Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-teks mb-1.5">
                            Ulangi Kata Sandi
                        </label>
                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               required
                               autocomplete="new-password"
                               placeholder="••••••••"
                               class="w-full px-4 py-2.5 rounded-lg bg-surface-2 border border-line text-teks placeholder-teks-redup/50 focus:outline-none focus:ring-2 focus:ring-emas focus:border-emas text-sm transition-colors" />
                    </div>

                    <!-- Tombol Daftar -->
                    <div class="pt-2">
                        <button type="submit"
                                class="w-full py-3 px-4 rounded-lg bg-emas hover:bg-emas-redup text-[#0F0D0C] font-semibold text-sm tracking-wide transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-emas focus:ring-offset-2 focus:ring-offset-bg shadow-md cursor-pointer">
                            Daftar Sekarang
                        </button>
                    </div>
                </form>

                <!-- Link ke Masuk -->
                <div class="mt-6 pt-6 border-t border-line text-center">
                    <p class="text-xs text-teks-redup">
                        Sudah memiliki akun?
                        <a href="{{ route('login') }}" class="text-emas hover:underline font-medium ml-1">
                            Masuk ke akun Anda
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
