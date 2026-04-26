<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

use App\Models\Order;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('role', 'user')->first();

        // Jika user tidak ditemukan (biar nggak error saat migrate:fresh)
        if (!$user) return;

        $orders = [
            [
                'user_id' => $user->id,
                'recipient_name' => 'Abil (Penerima)',
                'recipient_phone' => '081299998888',
                'total_price' => 500000,
                'status' => 'pending',
                'address' => 'Jl. Kampus IT Cybernetix No. 1',
                'delivery_date' => now()->addDays(3),
                'greeting_card' => 'Semoga sukses buat project Capstone-nya!',
            ],
            [
                'user_id' => $user->id,
                'recipient_name' => 'Siti Aminah',
                'recipient_phone' => '082155554444',
                'total_price' => 750000,
                'status' => 'processing', // Sedang dirangkai
                'address' => 'Gedung Serbaguna Padang, Lantai 2',
                'delivery_date' => now()->addDays(1),
                'greeting_card' => 'Selamat atas pembukaan toko barunya!',
            ],
            [
                'user_id' => $user->id,
                'recipient_name' => 'Budi Santoso',
                'recipient_phone' => '081322221111',
                'total_price' => 300000,
                'status' => 'shipped', // Dalam pengiriman
                'address' => 'Perumahan Indah Permai Blok C-10',
                'delivery_date' => now(),
                'greeting_card' => 'Happy Graduation, Bro! Sukses selalu.',
            ],
            [
                'user_id' => $user->id,
                'recipient_name' => 'Lestari Putri',
                'recipient_phone' => '085244443333',
                'total_price' => 1250000,
                'status' => 'completed', // Sudah sampai
                'address' => 'Hotel Grand Zuri, Ballroom A',
                'delivery_date' => now()->subDays(2),
                'greeting_card' => 'Selamat menempuh hidup baru ya!',
            ],
            [
                'user_id' => $user->id,
                'recipient_name' => 'Ikhsan IT',
                'recipient_phone' => '081166667777',
                'total_price' => 450000,
                'status' => 'cancelled', // Dibatalkan (biar variatif)
                'address' => 'Kost Cyber, Depan Kampus',
                'delivery_date' => now()->addDays(5),
                'greeting_card' => 'Maaf telat ngucapin, sukses ya!',
            ],
        ];

        foreach ($orders as $orderData) {
            Order::create($orderData);
        }
    }
}
