<x-layouts.dashboard title="Dasbor Super Admin Platform">
    <!-- Header Dasbor Super Admin -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-line pb-6">
            <div>
                <div class="flex items-center space-x-3 mb-2">
                    <span class="px-2.5 py-1 rounded bg-rose-950/60 text-rose-300 border border-rose-800/40 text-xs font-semibold">
                        Pusat Kendali Platform
                    </span>
                    <span class="text-xs text-teks-redup">
                        Instansi Berjalan: <strong class="text-emas">{{ $configDaerah['nama_platform'] }} ({{ $configDaerah['daerah'] }})</strong>
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-serif font-bold text-emas">
                    Dasbor Pengelola Platform Pusat
                </h1>
                <p class="text-sm text-teks-redup mt-1 max-w-2xl">
                    Pengawasan performa bisnis multi-daerah, kelola hak akses akun pengguna, serta observasi konfigurasi instansi daerah dari satu panel terpadu.
                </p>
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ route('super.pengguna.index') }}"
                   class="px-4 py-2 bg-emas text-bg text-sm font-semibold rounded-lg hover:bg-[#c2963d] transition-all shadow">
                    Kelola Pengguna
                </a>
                <a href="{{ route('super.daerah.index') }}"
                   class="px-4 py-2 bg-surface-2 hover:bg-line text-teks text-sm font-medium rounded-lg border border-line transition-all">
                    Daerah Mitra
                </a>
            </div>
        </div>
    </div>

    <!-- Ringkasan Metrik Platform Keseluruhan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <!-- Metrik 1: Total Pengguna Terdaftar -->
        <div class="bg-surface border border-line rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-teks-redup uppercase tracking-wider">Total Pengguna</span>
                <span class="p-2 rounded-lg bg-surface-2 border border-line text-emas">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-bold text-teks">{{ $metrics['totalUsers'] }} <span class="text-xs font-normal text-teks-redup font-mono">Akun</span></div>
            <div class="text-[11px] text-teks-redup mt-2 flex flex-wrap gap-x-2 gap-y-1">
                <span>{{ $metrics['totalPembeli'] }} Pembeli</span> &bull;
                <span>{{ $metrics['totalPenjual'] }} Penjual</span> &bull;
                <span>{{ $metrics['totalAdmin'] }} Admin</span> &bull;
                <span>{{ $metrics['totalSuperAdmin'] }} Super</span>
            </div>
        </div>

        <!-- Metrik 2: Total UMKM & Produk Terdaftar -->
        <div class="bg-surface border border-line rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-teks-redup uppercase tracking-wider">Katalog & Mitra</span>
                <span class="p-2 rounded-lg bg-surface-2 border border-line text-sky-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-bold text-teks">{{ $metrics['totalProduk'] }} <span class="text-xs font-normal text-teks-redup font-mono">Produk</span></div>
            <p class="text-xs text-teks-redup mt-1.5 flex items-center">
                <span class="w-2 h-2 rounded-full bg-emerald-400 inline-block mr-1.5"></span>
                Berasal dari {{ $metrics['totalUmkm'] }} Profil UMKM Terdaftar
            </p>
        </div>

        <!-- Metrik 3: Nilai GMV Platform -->
        <div class="bg-surface border border-line rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-teks-redup uppercase tracking-wider">Gross Merchandise Value</span>
                <span class="p-2 rounded-lg bg-surface-2 border border-line text-emerald-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <div class="text-xl sm:text-2xl font-bold text-emas">
                Rp{{ number_format($metrics['totalGmv'], 0, ',', '.') }}
            </div>
            <p class="text-xs text-teks-redup mt-1.5 font-mono">
                Dari {{ $metrics['totalPesanan'] }} total pesanan berhasil
            </p>
        </div>

        <!-- Metrik 4: Total Bantuan Subsidi Logistik -->
        <div class="bg-surface border border-line rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-teks-redup uppercase tracking-wider">Total Subsidi Logistik</span>
                <span class="p-2 rounded-lg bg-surface-2 border border-line text-amber-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </span>
            </div>
            <div class="text-xl sm:text-2xl font-bold text-emerald-400">
                Rp{{ number_format($metrics['totalSubsidi'], 0, ',', '.') }}
            </div>
            <p class="text-xs text-teks-redup mt-1.5">
                Kemitraan Pemda & Perbankan BPD
            </p>
        </div>
    </div>

    <!-- Sorotan Konfigurasi Multi-Daerah Aktif (Buktinya Skalabilitas Multi-Tenant) -->
    <div class="bg-surface border border-line rounded-xl p-6 shadow mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between border-b border-line pb-4 mb-6 gap-3">
            <div>
                <span class="text-[11px] font-mono text-emas uppercase tracking-wider">Pemeriksaan Skalabilitas Konfigurasi</span>
                <h2 class="text-lg font-serif font-bold text-emas mt-0.5">
                    Konfigurasi Daerah Aktif Saat Ini (<code class="text-xs text-emerald-300">config/daerah.php</code>)
                </h2>
                <p class="text-xs text-teks-redup mt-0.5">
                    Platform dirancang modular: mengganti konfigurasi ini memungkinkan platform beroperasi seketika untuk pemda/daerah lain tanpa merombak kode.
                </p>
            </div>
            <a href="{{ route('super.daerah.index') }}"
               class="px-3 py-1.5 bg-surface-2 hover:bg-line text-xs font-medium text-teks rounded-lg border border-line transition-colors self-start sm:self-auto">
                Lihat Pipeline Daerah Mitra &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Parameter 1: Branding Platform & Daerah -->
            <div class="p-4 rounded-lg bg-surface-2 border border-line/60">
                <span class="text-[11px] font-medium text-teks-redup uppercase">Identitas & Wilayah</span>
                <div class="mt-2 space-y-1.5 text-xs">
                    <div>
                        <span class="text-teks-redup">Nama Platform:</span>
                        <span class="font-bold text-emas ml-1">{{ $configDaerah['nama_platform'] }}</span>
                    </div>
                    <div>
                        <span class="text-teks-redup">Daerah Operasional:</span>
                        <span class="font-medium text-teks ml-1">{{ $configDaerah['daerah'] }}</span>
                    </div>
                </div>
            </div>

            <!-- Parameter 2: Dinas & Sponsor Pembiayaan -->
            <div class="p-4 rounded-lg bg-surface-2 border border-line/60">
                <span class="text-[11px] font-medium text-teks-redup uppercase">Kemitraan Pemda & BUMD</span>
                <div class="mt-2 space-y-1.5 text-xs">
                    <div>
                        <span class="text-teks-redup">Dinas Terkait:</span>
                        <span class="font-medium text-teks ml-1">{{ $configDaerah['dinas'] }}</span>
                    </div>
                    <div>
                        <span class="text-teks-redup">Sponsor Pembiayaan:</span>
                        <span class="font-medium text-teks ml-1">{{ $configDaerah['sponsor'] }}</span>
                    </div>
                </div>
            </div>

            <!-- Parameter 3: Kebijakan Subsidi Logistik -->
            <div class="p-4 rounded-lg bg-surface-2 border border-line/60">
                <span class="text-[11px] font-medium text-teks-redup uppercase">Skema Subsidi Logistik</span>
                <div class="mt-2 space-y-1.5 text-xs">
                    <div>
                        <span class="text-teks-redup">Besaran Subsidi:</span>
                        <span class="font-bold text-emerald-400 ml-1">{{ $configDaerah['subsidi_persen'] }}% dari Total Ongkir</span>
                    </div>
                    <div>
                        <span class="text-teks-redup">Model Bisnis:</span>
                        <span class="font-medium text-teks ml-1">B2G2C (Pemda mensubsidi konsumen)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Zona Logistik yang Dikonfigurasi -->
        <div class="mt-6 border-t border-line/60 pt-4">
            <h3 class="text-xs font-semibold text-teks-redup uppercase tracking-wider mb-3">
                Tarif Zona Logistik yang Aktif dari Konfigurasi:
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @foreach ($configDaerah['zona'] as $zonaNama => $tarif)
                    <div class="p-3 rounded-lg bg-[#0F0D0C] border border-line flex items-center justify-between">
                        <span class="text-xs font-medium text-teks">{{ $zonaNama }}</span>
                        <div class="text-right">
                            <span class="text-xs font-mono font-bold text-emas">Rp{{ number_format($tarif, 0, ',', '.') }}</span>
                            <span class="block text-[10px] text-emerald-400 font-mono">
                                Sub: -Rp{{ number_format($tarif * ($configDaerah['subsidi_persen'] / 100), 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.dashboard>
