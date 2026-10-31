<?php

namespace App\Http\Controllers;

use App\Models\UmkmProfile;
use Illuminate\View\View;

class UmkmController extends Controller
{
    /**
     * Tampilkan profil UMKM terkurasi dan daftar produk miliknya.
     */
    public function show(int $id): View
    {
        $umkm = UmkmProfile::with([
            'user',
            'products' => function ($q) {
                $q->active()->with('category')->latest('id');
            },
        ])->findOrFail($id);

        return view('umkm.show', compact('umkm'));
    }
}
