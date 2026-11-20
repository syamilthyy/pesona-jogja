<x-layouts.dashboard title="Daftar Daerah Mitra">
    <!-- Header Section -->
    <div class="mb-6 border-b border-line pb-6">
        <div class="flex items-center space-x-2 text-xs text-teks-redup mb-1">
            <a href="{{ route('super.dashboard') }}" class="hover:text-emas transition-colors">Dasbor Pusat</a>
            <span>&bull;</span>
            <span class="text-emas">Daerah Mitra</span>
        </div>
        <h1 class="text-2xl font-serif font-bold text-emas">
            Daftar Daerah Mitra Platform Multi-Tenant
        </h1>
        <p class="text-xs sm:text-sm text-teks-redup mt-1 max-w-2xl">
            Arsitektur platform dirancang siap pakai (scalable) untuk berbagai pemerintah daerah di Indonesia. Setiap daerah dapat dikonfigurasi mandiri melalui file konfigurasi daerah.
        </p>
    </div>

    <!-- Kotak Narasi Presentasi Technopreneurship (Scalable B2G2C) -->
    <div class="mb-8 p-6 rounded-xl bg-surface border border-line shadow">
        <div class="flex items-start space-x-4">
            <div class="p-3 rounded-lg bg-emas/10 text-emas border border-emas/30 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <div>
                <h2 class="text-base font-serif font-bold text-emas">
                    Konsep Bisnis & Skalabilitas Multi-Daerah (B2G2C Platform)
                </h2>
                <p class="text-xs sm:text-sm text-teks-redup mt-1.5 leading-relaxed">
                    Setiap instansi pemerintah daerah (Dinas Koperasi & UMKM) bermitra dengan bank pembangunan daerah (BPD) setempat untuk menyediakan subsidi logistik. Model bisnis ini tidak memerlukan pembuatan kode aplikasi baru untuk setiap kota/kabupaten; cukup dengan menyesuaikan <code class="text-xs font-mono text-emerald-300">config/daerah.php</code>, platform secara otomatis mengadopsi identitas merek daerah, besaran subsidi, dinas pelaksana, dan sponsor lokal.
                </p>
            </div>
        </div>
    </div>

    <!-- Daftar Kartu Daerah Mitra -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($daerahMitra as $mitra)
            <div class="bg-surface border {{ $mitra['is_active'] ? 'border-emas/60 ring-1 ring-emas/30' : 'border-line' }} rounded-xl p-6 flex flex-col justify-between shadow">
                <div>
                    <!-- Header Kartu -->
                    <div class="flex items-center justify-between mb-4">
                        <span class="px-2 py-0.5 rounded font-mono font-bold text-xs {{ $mitra['is_active'] ? 'bg-emas text-bg' : 'bg-surface-2 text-teks-redup border border-line' }}">
                            {{ $mitra['kode'] }}
                        </span>
                        @if ($mitra['is_active'])
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-950/70 text-emerald-300 border border-emerald-800/50">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 mr-1.5 animate-pulse"></span>
                                {{ $mitra['status'] }}
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-surface-2 text-teks-redup border border-line">
                                {{ $mitra['status'] }}
                            </span>
                        @endif
                    </div>

                    <!-- Judul Platform & Nama Daerah -->
                    <h3 class="text-lg font-serif font-bold text-emas">
                        {{ $mitra['nama_platform'] }}
                    </h3>
                    <div class="text-xs font-medium text-teks mb-4">
                        {{ $mitra['nama'] }}
                    </div>

                    <!-- Rincian Parameter -->
                    <dl class="space-y-2.5 text-xs border-t border-line/60 pt-4">
                        <div>
                            <dt class="text-[11px] text-teks-redup font-medium">Dinas Pengampu:</dt>
                            <dd class="text-teks mt-0.5 font-medium">{{ $mitra['dinas'] }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-teks-redup font-medium">Sponsor Pembiayaan Logistik:</dt>
                            <dd class="text-teks mt-0.5 font-medium">{{ $mitra['sponsor'] }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-teks-redup font-medium">Skema Subsidi Ongkir:</dt>
                            <dd class="text-emerald-400 font-semibold mt-0.5">{{ $mitra['subsidi_ongkir'] }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-teks-redup font-medium">Sentra Wilayah:</dt>
                            <dd class="text-teks-redup mt-0.5 text-[11px]">{{ $mitra['cakupan_wilayah'] }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Footer Kartu: Keterangan Operasional -->
                <div class="mt-6 pt-4 border-t border-line/60 text-[11px] text-teks-redup italic bg-surface-2/40 -mx-6 -mb-6 p-4 rounded-b-xl">
                    {{ $mitra['catatan'] }}
                </div>
            </div>
        @endforeach
    </div>
</x-layouts.dashboard>
