<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Tampilkan keranjang
    public function index()
    {
        $cartItems = Cart::with('product')->where('user_id', auth()->id())->get();
        $total = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });
        return view('shop.cart.index', compact('cartItems', 'total'));
    }

    // Tambah ke keranjang
    public function add(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1']
        ]);

        $quantity = $validated['quantity'] ?? 1;

        // Prevent adding more than available stock
        $cartItem = Cart::where('user_id', auth()->id())
                ->where('product_id', $product->getKey())
                ->first();

        if ($cartItem) {
            $newQty = $cartItem->quantity + $quantity;
            if ($newQty > intval($product->getAttribute('stock') ?? 0)) {
                return back()->with('error', 'Jumlah melebihi stok tersedia untuk produk: ' . $product->getAttribute('name'));
            }

            $cartItem->quantity = $newQty;
            $cartItem->save();
        } else {
            if ($quantity > intval($product->getAttribute('stock') ?? 0)) {
                return back()->with('error', 'Jumlah melebihi stok tersedia untuk produk: ' . $product->getAttribute('name'));
            }

            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $product->getKey(),
                'quantity' => $quantity
            ]);
        }

        return back()->with('success', 'Produk ditambahkan ke keranjang');
    }

    // Update qty di keranjang
    public function update(Request $request, Cart $cart)
    {
        // Ensure product relation is loaded
        $cart->load('product');

        $rules = [
            'quantity' => ['required', 'integer', 'min:1']
        ];

        // Add max rule according to product stock
        $max = intval($cart->product->stock ?? 0);
        if ($max > 0) {
            $rules['quantity'][] = 'max:' . $max;
        }

        $validated = $request->validate($rules);

        // Extra safety check
        if ($validated['quantity'] > $max) {
            return back()->with('error', 'Jumlah melebihi stok tersedia untuk produk: ' . $cart->product->name);
        }

        $cart->update($validated);
        return back()->with('success', 'Keranjang diperbarui');
    }

    // Hapus dari keranjang
    public function remove(Cart $cart)
    {
        $cart->delete();
        return back()->with('success', 'Produk dihapus dari keranjang');
    }
}
