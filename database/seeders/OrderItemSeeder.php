<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;


class OrderItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // database/seeders/OrderItemSeeder.php
    public function run(): void
    {
        $order = Order::first();
        $product = Product::first();

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price_at_buy' => $product->price,
        ]);
    }
}
