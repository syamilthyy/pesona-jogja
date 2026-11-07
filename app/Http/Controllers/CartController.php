<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Tampilkan halaman keranjang belanja (/keranjang)
     */
    public function index(CartService $cartService)
    {
        $items = $cartService->getCartItems();
        $subtotal = $cartService->getSubtotal();

        return view('keranjang.index', compact('items', 'subtotal'));
    }

    /**
     * Tambahkan produk ke keranjang belanja
     */
    public function store(Request $request, CartService $cartService)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'qty' => ['nullable', 'integer', 'min:1'],
        ], [
            'product_id.required' => 'Produk wajib dipilih.',
            'product_id.exists' => 'Produk tidak ditemukan di sistem.',
            'qty.min' => 'Jumlah produk minimal 1 buah.',
        ]);

        $qty = (int) ($validated['qty'] ?? 1);
        $result = $cartService->add((int) $validated['product_id'], $qty);

        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        return redirect()->route('keranjang.index')
            ->with('success', $result['message']);
    }

    /**
     * Perbarui kuantitas produk di keranjang
     */
    public function update(Request $request, $productId, CartService $cartService)
    {
        $validated = $request->validate([
            'qty' => ['required', 'integer', 'min:0'],
        ], [
            'qty.required' => 'Jumlah produk wajib diisi.',
            'qty.integer' => 'Jumlah produk harus berupa angka bulat.',
            'qty.min' => 'Jumlah produk tidak boleh negatif.',
        ]);

        $result = $cartService->update((int) $productId, (int) $validated['qty']);

        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        return redirect()->route('keranjang.index')
            ->with('success', $result['message']);
    }

    /**
     * Hapus item dari keranjang belanja
     */
    public function destroy($productId, CartService $cartService)
    {
        $cartService->remove((int) $productId);

        return redirect()->route('keranjang.index')
            ->with('success', 'Produk telah dihapus dari keranjang belanja.');
    }
}
