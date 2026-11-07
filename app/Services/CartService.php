<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class CartService
{
    /**
     * Dapatkan semua item di keranjang belanja dengan objek Product terisi.
     * Mengembalikan Collection item yang memiliki atribut:
     * - product_id
     * - qty
     * - product (Model Product beserta umkmProfile)
     * - subtotal (harga * qty)
     */
    public function getCartItems(): Collection
    {
        if (Auth::check()) {
            $dbItems = CartItem::query()
                ->with(['product.umkmProfile', 'product.category'])
                ->where('user_id', Auth::id())
                ->get();

            return $dbItems->map(function ($item) {
                $subtotal = $item->product ? ($item->product->harga * $item->qty) : 0;
                $item->subtotal = $subtotal;
                return $item;
            });
        }

        $sessionCart = session()->get('cart', []);
        if (empty($sessionCart)) {
            return collect();
        }

        $productIds = array_keys($sessionCart);
        $products = Product::query()
            ->with(['umkmProfile', 'category'])
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        $items = collect();
        foreach ($sessionCart as $productId => $qty) {
            if ($products->has($productId)) {
                $product = $products->get($productId);
                $qty = (int) $qty;
                $items->push((object) [
                    'id' => $productId,
                    'product_id' => $productId,
                    'qty' => $qty,
                    'product' => $product,
                    'subtotal' => $product->harga * $qty,
                ]);
            }
        }

        return $items;
    }

    /**
     * Hitung total subtotal seluruh barang di keranjang.
     */
    public function getSubtotal(): int
    {
        return (int) $this->getCartItems()->sum('subtotal');
    }

    /**
     * Hitung jumlah total kuantitas barang di keranjang.
     * Untuk pengguna login: dihitung dengan satu query langsung ke database.
     * Untuk tamu: dihitung dari array session.
     */
    public function getTotalQty(): int
    {
        if (Auth::check()) {
            return (int) CartItem::where('user_id', Auth::id())->sum('qty');
        }

        $sessionCart = session()->get('cart', []);
        return (int) array_sum($sessionCart);
    }

    /**
     * Tambahkan produk ke keranjang belanja.
     * Mengembalikan array ['success' => bool, 'message' => string].
     */
    public function add(int $productId, int $qty = 1): array
    {
        $product = Product::active()->find($productId);

        if (!$product) {
            return [
                'success' => false,
                'message' => 'Produk tidak ditemukan atau sedang tidak aktif.',
            ];
        }

        if ($product->stok <= 0) {
            return [
                'success' => false,
                'message' => 'Stok produk ini sedang habis.',
            ];
        }

        $qty = max(1, $qty);

        if (Auth::check()) {
            $user = Auth::user();
            $existing = CartItem::where('user_id', $user->id)
                ->where('product_id', $productId)
                ->first();

            $currentQty = $existing ? $existing->qty : 0;
            $newQty = min($currentQty + $qty, $product->stok);

            if ($existing) {
                $existing->update(['qty' => $newQty]);
            } else {
                CartItem::create([
                    'user_id' => $user->id,
                    'product_id' => $productId,
                    'qty' => $newQty,
                ]);
            }

            return [
                'success' => true,
                'message' => "Produk {$product->nama} berhasil ditambahkan ke keranjang.",
            ];
        }

        // Keranjang tamu (session)
        $cart = session()->get('cart', []);
        $currentQty = $cart[$productId] ?? 0;
        $newQty = min($currentQty + $qty, $product->stok);
        $cart[$productId] = $newQty;
        session()->put('cart', $cart);

        return [
            'success' => true,
            'message' => "Produk {$product->nama} berhasil ditambahkan ke keranjang.",
        ];
    }

    /**
     * Perbarui kuantitas produk di keranjang.
     */
    public function update(int $productId, int $qty): array
    {
        $product = Product::active()->find($productId);

        if (!$product) {
            $this->remove($productId);
            return [
                'success' => false,
                'message' => 'Produk tidak lagi tersedia dan telah dihapus dari keranjang.',
            ];
        }

        if ($qty <= 0) {
            $this->remove($productId);
            return [
                'success' => true,
                'message' => "Produk {$product->nama} telah dihapus dari keranjang.",
            ];
        }

        $newQty = min($qty, $product->stok);

        if (Auth::check()) {
            CartItem::updateOrCreate(
                ['user_id' => Auth::id(), 'product_id' => $productId],
                ['qty' => $newQty]
            );
        } else {
            $cart = session()->get('cart', []);
            $cart[$productId] = $newQty;
            session()->put('cart', $cart);
        }

        return [
            'success' => true,
            'message' => "Jumlah produk {$product->nama} berhasil diperbarui.",
        ];
    }

    /**
     * Hapus satu item dari keranjang.
     */
    public function remove(int $productId): void
    {
        if (Auth::check()) {
            CartItem::where('user_id', Auth::id())
                ->where('product_id', $productId)
                ->delete();
        } else {
            $cart = session()->get('cart', []);
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }
    }

    /**
     * Kosongkan seluruh isi keranjang.
     */
    public function clear(): void
    {
        if (Auth::check()) {
            CartItem::where('user_id', Auth::id())->delete();
        }
        session()->forget('cart');
    }

    /**
     * Gabungkan keranjang tamu (array product_id => qty) ke akun pengguna di database.
     * Batasi jumlah produk dengan stok yang tersedia.
     */
    public function mergeCartArray(User $user, array $guestCart): void
    {
        if (empty($guestCart)) {
            return;
        }

        foreach ($guestCart as $productId => $guestQty) {
            $product = Product::active()->find($productId);
            if (!$product || $product->stok <= 0) {
                continue;
            }

            $existing = CartItem::where('user_id', $user->id)
                ->where('product_id', $productId)
                ->first();

            $currentDbQty = $existing ? $existing->qty : 0;
            $finalQty = min($currentDbQty + (int) $guestQty, $product->stok);

            if ($finalQty > 0) {
                CartItem::updateOrCreate(
                    ['user_id' => $user->id, 'product_id' => $productId],
                    ['qty' => $finalQty]
                );
            }
        }

        session()->forget('cart');
    }
}
