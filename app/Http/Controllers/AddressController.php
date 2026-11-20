<?php

namespace App\Http\Controllers;

use App\Models\UserAddress;
use App\Services\WilayahService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AddressController extends Controller
{
    /**
     * Tampilkan daftar buku alamat pengguna (pembeli).
     */
    public function index(): View
    {
        $addresses = Auth::user()->addresses;
        $provinsiList = WilayahService::getProvinsiList();

        return view('alamat.index', compact('addresses', 'provinsiList'));
    }

    /**
     * Simpan alamat baru ke buku alamat pengguna.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'nama_penerima' => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'string', 'max:25'],
            'provinsi' => ['required', 'string'],
            'kota' => ['required', 'string'],
            'kecamatan' => ['required', 'string'],
            'kode_pos' => ['required', 'string', 'max:10'],
            'alamat_jalan' => ['required', 'string'],
            'patokan' => ['nullable', 'string', 'max:255'],
            'is_utama' => ['nullable', 'boolean'],
        ], [
            'label.required' => 'Label alamat wajib diisi (misal: Rumah, Kantor).',
            'nama_penerima.required' => 'Nama lengkap penerima wajib diisi.',
            'telepon.required' => 'Nomor telepon penerima wajib diisi.',
            'provinsi.required' => 'Provinsi tujuan wajib dipilih.',
            'kota.required' => 'Kota/Kabupaten tujuan wajib dipilih.',
            'kecamatan.required' => 'Kecamatan tujuan wajib diisi.',
            'kode_pos.required' => 'Kode pos tujuan wajib diisi.',
            'alamat_jalan.required' => 'Alamat jalan / gedung / nomor rumah wajib diisi lengkap.',
        ]);

        $user = Auth::user();
        $isFirst = $user->addresses()->count() === 0;
        $setUtama = $isFirst || !empty($validated['is_utama']);

        $address = $user->addresses()->create([
            'label' => $validated['label'],
            'nama_penerima' => $validated['nama_penerima'],
            'telepon' => $validated['telepon'],
            'provinsi' => $validated['provinsi'],
            'kota' => $validated['kota'],
            'kecamatan' => $validated['kecamatan'],
            'kode_pos' => $validated['kode_pos'],
            'alamat_jalan' => $validated['alamat_jalan'],
            'patokan' => $validated['patokan'] ?? null,
            'is_utama' => false,
        ]);

        if ($setUtama) {
            $address->setAsUtama();
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Alamat pengiriman berhasil ditambahkan.',
                'address' => $address->fresh(),
                'ongkir_info' => WilayahService::hitungBiayaKirim($address->provinsi),
            ]);
        }

        return redirect()->back()->with('success', 'Alamat pengiriman berhasil ditambahkan.');
    }

    /**
     * Perbarui data alamat yang sudah ada.
     */
    public function update(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $address = Auth::user()->addresses()->findOrFail($id);

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'nama_penerima' => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'string', 'max:25'],
            'provinsi' => ['required', 'string'],
            'kota' => ['required', 'string'],
            'kecamatan' => ['required', 'string'],
            'kode_pos' => ['required', 'string', 'max:10'],
            'alamat_jalan' => ['required', 'string'],
            'patokan' => ['nullable', 'string', 'max:255'],
            'is_utama' => ['nullable', 'boolean'],
        ]);

        $address->update([
            'label' => $validated['label'],
            'nama_penerima' => $validated['nama_penerima'],
            'telepon' => $validated['telepon'],
            'provinsi' => $validated['provinsi'],
            'kota' => $validated['kota'],
            'kecamatan' => $validated['kecamatan'],
            'kode_pos' => $validated['kode_pos'],
            'alamat_jalan' => $validated['alamat_jalan'],
            'patokan' => $validated['patokan'] ?? null,
        ]);

        if (!empty($validated['is_utama'])) {
            $address->setAsUtama();
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Alamat pengiriman berhasil diperbarui.',
                'address' => $address->fresh(),
                'ongkir_info' => WilayahService::hitungBiayaKirim($address->provinsi),
            ]);
        }

        return redirect()->back()->with('success', 'Alamat pengiriman berhasil diperbarui.');
    }

    /**
     * Jadikan alamat ini sebagai alamat utama.
     */
    public function setUtama(int $id): JsonResponse|RedirectResponse
    {
        $address = Auth::user()->addresses()->findOrFail($id);
        $address->setAsUtama();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Alamat utama berhasil diperbarui.',
                'address' => $address->fresh(),
                'ongkir_info' => WilayahService::hitungBiayaKirim($address->provinsi),
            ]);
        }

        return redirect()->back()->with('success', 'Alamat utama berhasil diperbarui.');
    }

    /**
     * Hapus alamat dari buku alamat.
     */
    public function destroy(int $id): RedirectResponse
    {
        $address = Auth::user()->addresses()->findOrFail($id);
        $wasUtama = $address->is_utama;
        $address->delete();

        // Jika alamat yang dihapus adalah utama, jadikan alamat pertama yang tersisa sebagai utama
        if ($wasUtama) {
            $nextAddress = Auth::user()->addresses()->first();
            if ($nextAddress) {
                $nextAddress->setAsUtama();
            }
        }

        return redirect()->back()->with('success', 'Alamat pengiriman berhasil dihapus.');
    }

    /**
     * API JSON untuk mengambil daftar kota/kabupaten per provinsi.
     */
    public function getKota(Request $request): JsonResponse
    {
        $provinsi = $request->query('provinsi');
        $kota = WilayahService::getKotaByProvinsi($provinsi);

        return response()->json([
            'provinsi' => $provinsi,
            'kota' => $kota,
            'ongkir_info' => WilayahService::hitungBiayaKirim($provinsi),
        ]);
    }

    /**
     * API JSON untuk menghitung ongkir dan subsidi berdasarkan provinsi.
     */
    public function hitungOngkir(Request $request): JsonResponse
    {
        $provinsi = $request->query('provinsi');
        $ongkirInfo = WilayahService::hitungBiayaKirim($provinsi);

        return response()->json($ongkirInfo);
    }
}
