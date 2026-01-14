<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Tampilkan semua order (admin)
    public function index()
    {
        $orders = Order::with('user', 'orderItems')->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    // Checkout & buat order
    public function checkout()
    {
        $cartItems = Cart::with('product')->where('user_id', auth()->id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Keranjang kosong');
        }

        $total = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });

        // Validate stock for each item before creating order
        foreach ($cartItems as $item) {
            $available = intval($item->product->stock ?? 0);
            if ($item->quantity > $available) {
                return redirect()->route('cart.index')->with('error', 'Stok tidak cukup untuk produk: ' . $item->product->name);
            }
        }

        // Use transaction to ensure consistency
        $order = DB::transaction(function () use ($cartItems, $total) {
            $order = Order::create([
                'user_id' => auth()->id(),
                'total_price' => $total,
                'status' => 'pending'
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                            'order_id' => $order->getKey(),
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price
                ]);

                // Kurangi stok produk
                $item->product->decrement('stock', $item->quantity);
            }

            // Kosongkan keranjang
            Cart::where('user_id', auth()->id())->delete();

            return $order;
        });

        return redirect()->route('orders.receipt', $order->getKey())->with('success', 'Pesanan berhasil dibuat');
    }

    // Tampilkan bukti transaksi
    public function receipt(Order $order)
    {
        if ($order->getAttribute('user_id') !== auth()->id() && !auth()->user()->is_admin) {
            abort(403);
        }
        
        $order->load('orderItems.product');
        return view('shop.orders.receipt', compact('order'));
    }

    // Riwayat order user
    public function history()
    {
        $orders = Order::with('orderItems')->where('user_id', auth()->id())->paginate(10);
        return view('shop.orders.history', compact('orders'));
    }

    // Update status order (admin)
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,completed,cancelled'
        ]);
        
        $order->update($validated);
        return back()->with('success', 'Status order diperbarui');
    }
}
