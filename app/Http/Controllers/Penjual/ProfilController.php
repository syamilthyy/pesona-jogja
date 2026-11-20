<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfilController extends Controller
{
    /**
     * Tampilkan formulir edit profil UMKM.
     */
    public function index()
    {
        $user = Auth::user();
        $umkm = $user->umkmProfile;

        if (!$umkm) {
            abort(403, 'Profil UMKM tidak ditemukan.');
        }

        return view('penjual.profil', compact('umkm', 'user'));
    }

    /**
     * Perbarui data profil UMKM penjual.
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $umkm = $user->umkmProfile;

        if (!$umkm) {
            abort(403, 'Profil UMKM tidak ditemukan.');
        }

        $validated = $request->validate([
            'nama_usaha' => ['required', 'string', 'max:255'],
            'wilayah' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'deskripsi' => ['required', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
        ], [
            'nama_usaha.required' => 'Nama usaha UMKM wajib diisi.',
            'nama_usaha.max' => 'Nama usaha tidak boleh lebih dari 255 karakter.',
            'wilayah.required' => 'Wilayah kabupaten/kecamatan wajib diisi.',
            'alamat.required' => 'Alamat lengkap tempat usaha wajib diisi.',
            'deskripsi.required' => 'Deskripsi profil usaha wajib diisi.',
            'logo.image' => 'Berkas logo harus berupa gambar.',
            'logo.mimes' => 'Format logo yang diizinkan hanya JPG, JPEG, PNG, atau WEBP.',
            'logo.max' => 'Ukuran berkas logo maksimal 2 MB.',
        ]);

        if ($request->hasFile('logo')) {
            if ($umkm->logo_path && Storage::disk('public')->exists('logos/' . $umkm->logo_path)) {
                Storage::disk('public')->delete('logos/' . $umkm->logo_path);
            }

            $file = $request->file('logo');
            $logoName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('logos', $logoName, 'public');
            $umkm->logo_path = $logoName;
        }

        $umkm->nama_usaha = $validated['nama_usaha'];
        $umkm->wilayah = $validated['wilayah'];
        $umkm->alamat = $validated['alamat'];
        $umkm->deskripsi = $validated['deskripsi'];
        $umkm->save();

        return redirect()->route('penjual.profil.index')->with('success', 'Profil UMKM berhasil diperbarui.');
    }
}
