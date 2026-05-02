<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product; // Pakai Model lebih bagus

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil ID category yang sudah ada
        $papan = Category::where('name', 'Bunga Papan Ucapan')->first()?->id;
        $bouquet = Category::where('name', 'Hand Bouquet')->first()?->id;
        $valentine = Category::where('name', 'Valentine')->first()?->id;

        $products = [
            [
                'category_id' => $bouquet,
                'name' => 'Pinky flowers Bouquet',
                'price' => 750000,
                'description' => 'Papan bunga ukuran besar untuk peresmian toko.',
                'image' => 'products/bunga4.jpg', // SESUAIKAN NAMA FILE
                'stock' => 5,
            ],
            [
                'category_id' => $bouquet,
                'name' => 'Pinky flowers Cute',
                'price' => 750000,
                'description' => 'Papan bunga ukuran besar untuk peresmian toko.',
                'image' => 'products/bunga.jpg', // SESUAIKAN NAMA FILE
                'stock' => 5,
            ],
            [
                'category_id' => $bouquet,
                'name' => 'Rose Bouquet Classic',
                'price' => 300000,
                'description' => 'Buket mawar merah segar isi 10 tangkai.',
                'image' => 'products/wisuda1.jpg', // SESUAIKAN NAMA FILE
                'stock' => 5,
            ],
            [
                'category_id' => $valentine,
                'name' => 'Valentine Bouquet',
                'price' => 250000,
                'description' => 'Buket bunga matahari untuk hadiah wisuda.',
                'image' => 'products/valentin3.jpg', // SESUAIKAN NAMA FILE
                'stock' => 5,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
