<x-layouts.app title="Dasbor Super Admin">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-surface border border-line rounded-xl p-8">
            <div class="flex items-center justify-between border-b border-line pb-4 mb-6">
                <div>
                    <h1 class="text-2xl font-serif font-bold text-emas">Dasbor Super Admin Platform</h1>
                    <p class="text-xs text-teks-redup mt-1">Area pengawasan multi-daerah dan manajemen akun pengguna</p>
                </div>
                <span class="px-3 py-1 bg-surface-2 border border-line text-xs text-rose-300 rounded-md">
                    Role: {{ Auth::user()->role_label }}
                </span>
            </div>
            <p class="text-sm text-teks-redup">
                Selamat datang, <strong>{{ Auth::user()->name }}</strong>. Halaman ini diproteksi oleh middleware <code class="text-emas">role:super_admin</code>. Fitur manajemen pengguna dan daftar mitra daerah akan dibangun pada Tahap 5.
            </p>
        </div>
    </div>
</x-layouts.app>
