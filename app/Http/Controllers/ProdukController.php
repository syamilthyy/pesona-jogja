<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProdukController extends Controller
{
    /**
     * Tampilkan katalog produk dengan filter kategori, pencarian, dan paginasi (8 per halaman).
     */
    public function index(Request $request): View
    {
        $query = Product::query()->active()->with(['category', 'umkmProfile']);

        // Filter Kategori
        $kategoriSlug = $request->query('kategori');
        $selectedCategory = null;
        if ($kategoriSlug) {
            $selectedCategory = Category::where('slug', $kategoriSlug)->first();
            if ($selectedCategory) {
                $query->where('category_id', $selectedCategory->id);
            }
        }

        // Pencarian Nama / Deskripsi
        $search = $request->query('q');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // Urutan terbaru dan paginasi 8 per halaman sesuai instruksi Mil
        $products = $query->latest('id')->paginate(8)->withQueryString();

        $categories = Category::withCount(['products' => function ($q) {
            $q->active();
        }])->get();

        return view('produk.index', compact('products', 'categories', 'selectedCategory', 'search'));
    }

    /**
     * Tampilkan detail produk dan storytelling budaya.
     */
    public function show(string $slug): View
    {
        $product = Product::where('slug', $slug)
            ->active()
            ->with(['category', 'umkmProfile', 'images'])
            ->firstOrFail();

        // Rekomendasi produk terkurasi lainnya dari kategori yang sama
        $produkLain = Product::where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->active()
            ->with(['category', 'umkmProfile'])
            ->take(4)
            ->get();

        return view('produk.show', compact('product', 'produkLain'));
    }
}
