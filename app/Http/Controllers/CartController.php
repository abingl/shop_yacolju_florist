<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;


class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::with('product')->where('user_id', auth()->id())->get();
        return Inertia::render('Frontend/Cart', [
            'carts' => $carts // Pastikan variabel ini dikirim!
        ]);
    }

    public function store(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);

        Cart::updateOrCreate(
            ['user_id' => auth()->id(), 'product_id' => $request->product_id],
            ['quantity' => DB::raw('quantity + 1')]
        );

        return back()->with('message', 'Bunga berhasil ditambah ke keranjang! 🌸');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
            'address' => 'required|string',
            'delivery_date' => 'required|date',
            'greeting_card' => 'nullable|string',
        ]);

        $cartItems = Cart::where('user_id', auth()->id())->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Keranjang lo masih kosong, Bro!');
        }

        return DB::transaction(function () use ($request, $cartItems) {
            $totalPrice = 0;

            // 1. Buat Order Utama
            $order = Order::create([
                'user_id' => auth()->id(),
                'recipient_name' => $request->recipient_name,
                'recipient_phone' => $request->recipient_phone,
                'address' => $request->address,
                'delivery_date' => $request->delivery_date,
                'greeting_card' => $request->greeting_card,
                'status' => 'pending',
                'total_price' => 0
            ]);

            // 2. Loop item keranjang ke Order Items
            foreach ($cartItems as $item) {
                $product = Product::find($item->product_id);
                $subTotal = $product->price * $item->quantity;
                $totalPrice += $subTotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price_at_buy' => $product->price
                ]);
            }

            // 3. Update Total Harga Final & Hapus Keranjang
            $order->update(['total_price' => $totalPrice]);
            Cart::where('user_id', auth()->id())->delete();

            return redirect()->route('Frontend.orders.index')->with('message', 'Pesanan berhasil dibuat!');
        });
    }

    public function destroy($id)
    {
        $cart = Cart::where('user_id', auth()->id())->where('id', $id)->firstOrFail();
        $cart->delete();
        return back()->with('message', 'Item dihapus dari keranjang.');
    }
}
