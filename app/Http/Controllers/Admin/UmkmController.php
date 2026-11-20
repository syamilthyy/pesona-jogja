<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UmkmProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UmkmController extends Controller
{
    /**
     * Tampilkan daftar UMKM mitra terdaftar di daerah.
     */
    public function index(Request $request): View
    {
        $query = UmkmProfile::with('user')->withCount('products');

        $search = $request->query('q');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_usaha', 'like', "%{$search}%")
                  ->orWhere('wilayah', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $umkms = $query->orderBy('nama_usaha')->paginate(10)->withQueryString();

        return view('admin.umkm.index', compact('umkms', 'search'));
    }
}
