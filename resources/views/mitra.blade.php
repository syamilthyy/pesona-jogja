<x-layouts.app title="Informasi Kemitraan UMKM">
    <!-- Header / Banner Kemitraan -->
    <section class="relative py-16 sm:py-20 lg:py-24 border-b border-line overflow-hidden">
        <!-- Kawung background -->
        <x-ornamen.kawung-bg opacity="opacity-5" />

        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center z-10">
            <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-surface-2 border border-line text-xs text-emas mb-5">
                <span class="w-2 h-2 rounded-full bg-emas animate-pulse"></span>
                <span>Program Kurasi Resmi {{ config('daerah.dinas') }}</span>
            </div>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-serif font-bold text-teks tracking-tight leading-tight mb-6">
                Bergabung Menjadi Mitra UMKM <span class="text-emas">{{ config('daerah.nama_platform') }}</span>
            </h1>

            <p class="text-base sm:text-lg text-teks-redup leading-relaxed max-w-2xl mx-auto">
                {{ config('daerah.nama_platform') }} adalah platform marketplace resmi yang bekerja sama langsung dengan Pemerintah {{ config('daerah.daerah') }}. Hanya produk UMKM yang telah melalui proses kurasi ketat yang dapat dipasarkan di sini untuk menjaga autentisitas dan mutu karya daerah.
            </p>

            <x-ornamen.pembatas class="max-w-xs my-8" />
        </div>
    </section>

    <!-- Konten Kemitraan -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-16">

        <!-- 1. Syarat Kemitraan -->
        <section>
            <div class="text-center max-w-xl mx-auto mb-10">
                <span class="text-xs uppercase tracking-widest text-emas font-semibold block mb-1">
                    Kriteria Kelayakan
                </span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-teks">
                    Syarat Menjadi Mitra UMKM
                </h2>
                <p class="text-xs sm:text-sm text-teks-redup mt-2">
                    Standar kurasi mutu untuk memastikan setiap produk yang tayang memiliki nilai keaslian dan legalitas yang sah.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Syarat 1 -->
                <div class="relative bg-surface p-6 sm:p-8 rounded-xl border border-line">
                    <div class="absolute top-2 right-2">
                        <x-ornamen.sudut position="top-right" class="w-4 h-4 text-emas" />
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-surface-2 border border-line flex items-center justify-center text-emas font-serif font-bold text-lg mb-4">
                        1
                    </div>
                    <h3 class="text-lg font-serif font-bold text-teks mb-2">UMKM Lokal Asli Daerah</h3>
                    <p class="text-sm text-teks-redup leading-relaxed">
                        Unit usaha terdaftar dan memproduksi karyanya di wilayah {{ config('daerah.daerah') }}, dengan memberdayakan tenaga kerja atau pengrajin lokal setempat.
                    </p>
                </div>

                <!-- Syarat 2 -->
                <div class="relative bg-surface p-6 sm:p-8 rounded-xl border border-line">
                    <div class="absolute top-2 right-2">
                        <x-ornamen.sudut position="top-right" class="w-4 h-4 text-emas" />
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-surface-2 border border-line flex items-center justify-center text-emas font-serif font-bold text-lg mb-4">
                        2
                    </div>
                    <h3 class="text-lg font-serif font-bold text-teks mb-2">Produk Lolos Kurasi Mutu</h3>
                    <p class="text-sm text-teks-redup leading-relaxed">
                        Karya atau produk telah lulus uji standar mutu, higienitas, dan kelayakan kemasan yang diverifikasi secara langsung oleh {{ config('daerah.dinas') }}.
                    </p>
                </div>
            </div>
        </section>

        <!-- 2. Alur Bergabung -->
        <section class="bg-surface-2 -mx-4 sm:-mx-6 lg:-mx-8 px-4 sm:px-6 lg:px-8 py-12 sm:py-16 border-y border-line">
            <div class="max-w-5xl mx-auto">
                <div class="text-center max-w-xl mx-auto mb-10">
                    <span class="text-xs uppercase tracking-widest text-emas font-semibold block mb-1">
                        Tahapan Partisipasi
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-serif font-bold text-teks">
                        Alur Pendaftaran & Kurasi
                    </h2>
                    <p class="text-xs sm:text-sm text-teks-redup mt-2">
                        Proses pendampingan terstruktur dari tahap pengajuan hingga produk siap dijual.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Langkah 1 -->
                    <div class="bg-surface p-6 rounded-xl border border-line relative">
                        <span class="text-xs font-bold text-emas tracking-wider block mb-1">LANGKAH 01</span>
                        <h4 class="font-serif font-bold text-teks text-base mb-2">Pengajuan Lewat Dinas</h4>
                        <p class="text-xs text-teks-redup leading-relaxed">
                            Pelaku UMKM mengajukan berkas usaha dan sampel produk ke loket kurasi {{ config('daerah.dinas') }}.
                        </p>
                    </div>

                    <!-- Langkah 2 -->
                    <div class="bg-surface p-6 rounded-xl border border-line relative">
                        <span class="text-xs font-bold text-emas tracking-wider block mb-1">LANGKAH 02</span>
                        <h4 class="font-serif font-bold text-teks text-base mb-2">Kurasi Mutu Produk</h4>
                        <p class="text-xs text-teks-redup leading-relaxed">
                            Penilaian kelayakan produk, bahan baku, narasi cerita budaya, kemasan, dan pemenuhan perizinan dasar.
                        </p>
                    </div>

                    <!-- Langkah 3 -->
                    <div class="bg-surface p-6 rounded-xl border border-line relative">
                        <span class="text-xs font-bold text-emas tracking-wider block mb-1">LANGKAH 03</span>
                        <h4 class="font-serif font-bold text-teks text-base mb-2">Onboarding Platform</h4>
                        <p class="text-xs text-teks-redup leading-relaxed">
                            Tim platform membantu pembuatan foto produk berstandar profesional serta penyusunan profil usaha.
                        </p>
                    </div>

                    <!-- Langkah 4 -->
                    <div class="bg-surface p-6 rounded-xl border border-line relative">
                        <span class="text-xs font-bold text-emas tracking-wider block mb-1">LANGKAH 04</span>
                        <h4 class="font-serif font-bold text-teks text-base mb-2">Produk Tayang Resmi</h4>
                        <p class="text-xs text-teks-redup leading-relaxed">
                            Produk langsung dipasarkan di {{ config('daerah.nama_platform') }} dan mendapatkan fasilitas subsidi ongkir.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. Manfaat Kemitraan -->
        <section>
            <div class="text-center max-w-xl mx-auto mb-10">
                <span class="text-xs uppercase tracking-widest text-emas font-semibold block mb-1">
                    Nilai Tambah
                </span>
                <h2 class="text-2xl sm:text-3xl font-serif font-bold text-teks">
                    Manfaat Bergabung Bersama Kami
                </h2>
                <p class="text-xs sm:text-sm text-teks-redup mt-2">
                    Dukungan nyata ekosistem pemerintah dan perbankan daerah bagi kemajuan usaha Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Manfaat 1 -->
                <div class="bg-surface p-6 rounded-xl border border-line flex items-start space-x-4">
                    <div class="w-10 h-10 rounded-lg bg-surface-2 border border-line flex items-center justify-center shrink-0 text-emas">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-serif font-bold text-teks mb-1">Jaminan Autentisitas Resmi</h3>
                        <p class="text-xs text-teks-redup leading-relaxed">
                            Mendapatkan badge resmi "Mitra Terkurasi Pemda", meningkatkan reputasi dan kepercayaan konsumen secara signifikan.
                        </p>
                    </div>
                </div>

                <!-- Manfaat 2 -->
                <div class="bg-surface p-6 rounded-xl border border-line flex items-start space-x-4">
                    <div class="w-10 h-10 rounded-lg bg-surface-2 border border-line flex items-center justify-center shrink-0 text-emas">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-serif font-bold text-teks mb-1">Subsidi Ongkos Kirim {{ config('daerah.subsidi_persen') }}%</h3>
                        <p class="text-xs text-teks-redup leading-relaxed">
                            Subsidi ongkir ditanggung resmi oleh {{ config('daerah.sponsor') }}, membuat produk Anda kompetitif menjangkau pembeli di seluruh Indonesia.
                        </p>
                    </div>
                </div>

                <!-- Manfaat 3 -->
                <div class="bg-surface p-6 rounded-xl border border-line flex items-start space-x-4">
                    <div class="w-10 h-10 rounded-lg bg-surface-2 border border-line flex items-center justify-center shrink-0 text-emas">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-serif font-bold text-teks mb-1">Layanan Pelanggan Terpusat</h3>
                        <p class="text-xs text-teks-redup leading-relaxed">
                            Penanganan kendala pesanan, komplain pengiriman, dan layanan pembeli dibantu langsung oleh tim pengelola platform.
                        </p>
                    </div>
                </div>

                <!-- Manfaat 4 -->
                <div class="bg-surface p-6 rounded-xl border border-line flex items-start space-x-4">
                    <div class="w-10 h-10 rounded-lg bg-surface-2 border border-line flex items-center justify-center shrink-0 text-emas">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-serif font-bold text-teks mb-1">Promosi Lewat Humas Pemda</h3>
                        <p class="text-xs text-teks-redup leading-relaxed">
                            Produk terpilih diikutsertakan dalam promosi kanal resmi Pemda, katalog cenderamata kedinasan, dan event pameran daerah.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. Kontak & Loket Dinas -->
        <section class="bg-surface border border-line rounded-xl p-8 sm:p-10 relative">
            <div class="absolute top-2 left-2">
                <x-ornamen.sudut position="top-left" class="w-5 h-5 text-emas" />
            </div>
            <div class="absolute top-2 right-2">
                <x-ornamen.sudut position="top-right" class="w-5 h-5 text-emas" />
            </div>

            <div class="text-center max-w-xl mx-auto mb-8">
                <div class="w-12 h-12 rounded-lg bg-surface-2 border border-line flex items-center justify-center text-emas mx-auto mb-3">
                    <x-ornamen.gunungan class="w-7 h-7 text-emas" />
                </div>
                <h3 class="text-2xl font-serif font-bold text-emas">
                    Pusat Informasi & Loket Kurasi
                </h3>
                <p class="text-xs sm:text-sm text-teks-redup mt-1">
                    Kemitraan tidak melalui formulir mandiri online. Silakan kunjungi atau hubungi unit kurasi resmi di bawah ini:
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-2xl mx-auto text-sm">
                <div class="space-y-3">
                    <div>
                        <span class="block text-xs text-teks-redup">Instansi Penyelenggara:</span>
                        <strong class="text-teks block font-semibold">{{ config('daerah.dinas') }}</strong>
                    </div>
                    <div>
                        <span class="block text-xs text-teks-redup">Unit Pelaksana:</span>
                        <span class="text-teks">{{ config('daerah.kontak_dinas.unit') }}</span>
                    </div>
                    <div>
                        <span class="block text-xs text-teks-redup">Alamat Kantor:</span>
                        <span class="text-teks">{{ config('daerah.kontak_dinas.alamat') }}</span>
                    </div>
                </div>

                <div class="space-y-3">
                    <div>
                        <span class="block text-xs text-teks-redup">Telepon Layanan:</span>
                        <span class="text-emas font-medium">{{ config('daerah.kontak_dinas.telepon') }}</span>
                    </div>
                    <div>
                        <span class="block text-xs text-teks-redup">Pos-el (Email):</span>
                        <span class="text-emas font-medium">{{ config('daerah.kontak_dinas.email') }}</span>
                    </div>
                    <div>
                        <span class="block text-xs text-teks-redup">Jam Operasional:</span>
                        <span class="text-teks">{{ config('daerah.kontak_dinas.jam_layanan') }}</span>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-line text-center text-xs text-teks-redup">
                <em>Catatan: Kontak dan alamat di atas merupakan data contoh untuk keperluan purwarupa sistem.</em>
            </div>
        </section>

    </div>
</x-layouts.app>
