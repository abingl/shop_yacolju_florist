<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Cart;

use App\Models\Product;
use App\Models\User;


class CartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Cari user yang mau kita kasih keranjang
        $user = User::where('role', 'user')->first();

        // 2. Cari produk bunga yang mau dimasukin ke keranjang
        $product = Product::where('name', 'Rose Bouquet Classic')->first();

        // 3. Masukin ke tabel carts
        Cart::create([
            'user_id' => $user->id, // ID-nya otomatis dapet dari hasil cari di atas
            'product_id' => $product->id, // ID produknya juga otomatis
            'quantity' => 2, // Ceritanya dia mau beli 2 buket
        ]);
    }
}
