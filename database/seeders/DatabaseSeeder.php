<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;



class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. User dulu (Induk dari segala Induk)
        User::create([
            'name' => 'Abil Admin',
            'email' => 'admin@gmail.com',
            'phone' => '081234567890',
            'password' => bcrypt('abilsukses'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Ikhsan User',
            'email' => 'user@gmail.com',
            'password' => bcrypt('abilsukses'),
            'role' => 'user',
        ]);

        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
            CartSeeder::class,   // Cart butuh data User dan Product
            OrderSeeder::class,  // Order butuh data User
            OrderItemSeeder::class, // OrderItem butuh data Order dan Product
        ]);
    }
}
