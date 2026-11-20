<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProdukController extends Controller
{
    /**
     * Tampilkan semua produk UMKM di daerah untuk pengawasan dan kurasi dinas.
     */
    public function index(Request $request): View
    {
        $query = Product::with(['umkmProfile', 'category']);

        // Filter Berdasarkan Kategori
        $kategoriId = $request->query('kategori_id');
        if ($kategoriId) {
            $query->where('category_id', $kategoriId);
        }

        // Filter Berdasarkan Status Aktif / Nonaktif
        $status = $request->query('status');
        if ($status === 'aktif') {
            $query->where('is_active', true);
        } elseif ($status === 'nonaktif') {
            $query->where('is_active', false);
        }

        // Pencarian Nama Produk atau Nama UMKM
        $search = $request->query('q');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhereHas('umkmProfile', function ($uq) use ($search) {
                      $uq->where('nama_usaha', 'like', "%{$search}%");
                  });
            });
        }

        $products = $query->latest('id')->paginate(10)->withQueryString();
        $categories = Category::orderBy('nama')->get();

        return view('admin.produk.index', compact('products', 'categories', 'kategoriId', 'status', 'search'));
    }

    /**
     * Ubah status kurasi produk (aktifkan / nonaktifkan dari katalog publik).
     */
    public function toggle(int $id): RedirectResponse
    {
        $product = Product::findOrFail($id);
        $product->is_active = !$product->is_active;
        $product->save();

        $statusTeks = $product->is_active
            ? 'aktif (tampil di katalog publik)'
            : 'nonaktif (disembunyikan dari katalog publik)';

        return redirect()->back()->with(
            'success',
            "Status kurasi produk '{$product->nama}' berhasil diubah menjadi {$statusTeks}."
        );
    }
}
