<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KategoriController extends Controller
{
    /**
     * Tampilkan daftar kategori produk beserta jumlah produk terkait.
     */
    public function index(): View
    {
        $categories = Category::withCount('products')->orderBy('nama')->get();

        return view('admin.kategori.index', compact('categories'));
    }

    /**
     * Simpan kategori produk baru dengan auto-slug.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.max' => 'Nama kategori maksimal 100 karakter.',
        ]);

        $baseSlug = Str::slug($validated['nama']);
        $slug = $baseSlug;
        $counter = 1;

        while (Category::where('slug', $slug)->exists()) {
            $counter++;
            $slug = "{$baseSlug}-{$counter}";
        }

        $category = Category::create([
            'nama' => $validated['nama'],
            'slug' => $slug,
        ]);

        return redirect()->route('admin.kategori.index')->with(
            'success',
            "Kategori '{$category->nama}' berhasil ditambahkan."
        );
    }

    /**
     * Perbarui data kategori produk.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.max' => 'Nama kategori maksimal 100 karakter.',
        ]);

        $baseSlug = Str::slug($validated['nama']);
        $slug = $baseSlug;
        $counter = 1;

        while (Category::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
            $counter++;
            $slug = "{$baseSlug}-{$counter}";
        }

        $category->update([
            'nama' => $validated['nama'],
            'slug' => $slug,
        ]);

        return redirect()->route('admin.kategori.index')->with(
            'success',
            "Kategori '{$category->nama}' berhasil diperbarui."
        );
    }

    /**
     * Hapus kategori produk jika tidak memiliki produk terkait.
     */
    public function destroy(int $id): RedirectResponse
    {
        $category = Category::findOrFail($id);

        $productCount = $category->products()->count();
        if ($productCount > 0) {
            return redirect()->back()->with(
                'error',
                "Kategori '{$category->nama}' tidak dapat dihapus karena masih memuat {$productCount} produk terkait. Pindahkan atau hapus produk terlebih dahulu."
            );
        }

        $nama = $category->nama;
        $category->delete();

        return redirect()->route('admin.kategori.index')->with(
            'success',
            "Kategori '{$nama}' berhasil dihapus."
        );
    }
}
