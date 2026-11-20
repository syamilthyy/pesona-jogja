<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    /**
     * Tampilkan daftar produk milik UMKM penjual.
     */
    public function index(Request $request)
    {
        $umkm = Auth::user()->umkmProfile;

        if (!$umkm) {
            abort(403, 'Profil UMKM tidak ditemukan.');
        }

        $query = Product::where('umkm_profile_id', $umkm->id)
            ->with('category');

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where('nama', 'like', "%{$keyword}%");
        }

        if ($request->filled('kategori')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->kategori);
            });
        }

        $products = $query->latest('id')->paginate(10)->withQueryString();
        $categories = Category::orderBy('nama')->get();

        return view('penjual.produk.index', compact('products', 'categories', 'umkm'));
    }

    /**
     * Tampilkan formulir tambah produk.
     */
    public function create()
    {
        $categories = Category::orderBy('nama')->get();

        return view('penjual.produk.create', compact('categories'));
    }

    /**
     * Simpan produk baru ke database.
     */
    public function store(Request $request)
    {
        $umkm = Auth::user()->umkmProfile;

        if (!$umkm) {
            abort(403, 'Profil UMKM tidak ditemukan.');
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'harga' => ['required', 'integer', 'min:500'],
            'stok' => ['required', 'integer', 'min:0'],
            'berat_gram' => ['required', 'integer', 'min:1'],
            'deskripsi' => ['required', 'string'],
            'cerita' => ['required', 'string'],
            'foto_utama' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Nama produk wajib diisi.',
            'nama.max' => 'Nama produk tidak boleh lebih dari 255 karakter.',
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'harga.required' => 'Harga produk wajib diisi.',
            'harga.integer' => 'Harga produk harus berupa bilangan bulat rupiah.',
            'harga.min' => 'Harga produk minimal Rp500.',
            'stok.required' => 'Jumlah stok produk wajib diisi.',
            'stok.integer' => 'Stok produk harus berupa angka bulat.',
            'stok.min' => 'Stok produk tidak boleh bernilai negatif.',
            'berat_gram.required' => 'Berat produk wajib diisi.',
            'berat_gram.integer' => 'Berat produk harus berupa angka.',
            'berat_gram.min' => 'Berat produk minimal 1 gram.',
            'deskripsi.required' => 'Deskripsi produk wajib diisi.',
            'cerita.required' => 'Cerita di balik karya wajib diisi untuk narasi budaya daerah.',
            'foto_utama.image' => 'Berkas yang diunggah harus berupa file gambar.',
            'foto_utama.mimes' => 'Format foto produk yang diizinkan hanya JPG, JPEG, PNG, atau WEBP.',
            'foto_utama.max' => 'Ukuran foto produk maksimal 2 MB.',
        ]);

        // Auto-generate slug unik
        $baseSlug = Str::slug($validated['nama']);
        $slug = $baseSlug;
        $counter = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        // Upload foto utama jika disertakan
        $fotoUtamaName = null;
        if ($request->hasFile('foto_utama')) {
            $file = $request->file('foto_utama');
            $fotoUtamaName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('products', $fotoUtamaName, 'public');
        }

        Product::create([
            'umkm_profile_id' => $umkm->id,
            'category_id' => $validated['category_id'],
            'nama' => $validated['nama'],
            'slug' => $slug,
            'deskripsi' => $validated['deskripsi'],
            'cerita' => $validated['cerita'],
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'berat_gram' => $validated['berat_gram'],
            'foto_utama' => $fotoUtamaName,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('penjual.produk.index')->with('success', 'Produk baru berhasil ditambahkan.');
    }

    /**
     * Tampilkan formulir ubah produk.
     */
    public function edit($id)
    {
        $umkm = Auth::user()->umkmProfile;

        if (!$umkm) {
            abort(403, 'Profil UMKM tidak ditemukan.');
        }

        $product = Product::findOrFail($id);

        if ($product->umkm_profile_id !== $umkm->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengubah produk ini.');
        }

        $categories = Category::orderBy('nama')->get();

        return view('penjual.produk.edit', compact('product', 'categories'));
    }

    /**
     * Perbarui data produk di database.
     */
    public function update(Request $request, $id)
    {
        $umkm = Auth::user()->umkmProfile;

        if (!$umkm) {
            abort(403, 'Profil UMKM tidak ditemukan.');
        }

        $product = Product::findOrFail($id);

        if ($product->umkm_profile_id !== $umkm->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk memperbarui produk ini.');
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'harga' => ['required', 'integer', 'min:500'],
            'stok' => ['required', 'integer', 'min:0'],
            'berat_gram' => ['required', 'integer', 'min:1'],
            'deskripsi' => ['required', 'string'],
            'cerita' => ['required', 'string'],
            'foto_utama' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Nama produk wajib diisi.',
            'nama.max' => 'Nama produk tidak boleh lebih dari 255 karakter.',
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'harga.required' => 'Harga produk wajib diisi.',
            'harga.integer' => 'Harga produk harus berupa bilangan bulat rupiah.',
            'harga.min' => 'Harga produk minimal Rp500.',
            'stok.required' => 'Jumlah stok produk wajib diisi.',
            'stok.integer' => 'Stok produk harus berupa angka bulat.',
            'stok.min' => 'Stok produk tidak boleh bernilai negatif.',
            'berat_gram.required' => 'Berat produk wajib diisi.',
            'berat_gram.integer' => 'Berat produk harus berupa angka.',
            'berat_gram.min' => 'Berat produk minimal 1 gram.',
            'deskripsi.required' => 'Deskripsi produk wajib diisi.',
            'cerita.required' => 'Cerita di balik karya wajib diisi untuk narasi budaya daerah.',
            'foto_utama.image' => 'Berkas yang diunggah harus berupa file gambar.',
            'foto_utama.mimes' => 'Format foto produk yang diizinkan hanya JPG, JPEG, PNG, atau WEBP.',
            'foto_utama.max' => 'Ukuran foto produk maksimal 2 MB.',
        ]);

        // Perbarui slug jika nama berubah
        if ($product->nama !== $validated['nama']) {
            $baseSlug = Str::slug($validated['nama']);
            $slug = $baseSlug;
            $counter = 1;
            while (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }
            $product->slug = $slug;
        }

        // Upload foto baru jika ada
        if ($request->hasFile('foto_utama')) {
            // Hapus file foto lama jika tersimpan di disk public
            if ($product->foto_utama && Storage::disk('public')->exists('products/' . $product->foto_utama)) {
                Storage::disk('public')->delete('products/' . $product->foto_utama);
            }

            $file = $request->file('foto_utama');
            $fotoUtamaName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('products', $fotoUtamaName, 'public');
            $product->foto_utama = $fotoUtamaName;
        }

        $product->category_id = $validated['category_id'];
        $product->nama = $validated['nama'];
        $product->deskripsi = $validated['deskripsi'];
        $product->cerita = $validated['cerita'];
        $product->harga = $validated['harga'];
        $product->stok = $validated['stok'];
        $product->berat_gram = $validated['berat_gram'];
        $product->is_active = $request->boolean('is_active');
        $product->save();

        return redirect()->route('penjual.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Hapus produk dari database.
     */
    public function destroy($id)
    {
        $umkm = Auth::user()->umkmProfile;

        if (!$umkm) {
            abort(403, 'Profil UMKM tidak ditemukan.');
        }

        $product = Product::findOrFail($id);

        if ($product->umkm_profile_id !== $umkm->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus produk ini.');
        }

        if ($product->foto_utama && Storage::disk('public')->exists('products/' . $product->foto_utama)) {
            Storage::disk('public')->delete('products/' . $product->foto_utama);
        }

        $product->delete();

        return redirect()->route('penjual.produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
