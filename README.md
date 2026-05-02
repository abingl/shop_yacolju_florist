# Shop Yacolju Florist - Capstone Project

Shop Yacolju Florist adalah platform E-Commerce toko buket bunga berbasis web 

## Teknologi yang Digunakan
Proyek ini dibangun dengan tech stack berikut:
- Framework: Laravel 11
- Frontend: Vue.js 3 (Inertia.js)
- Styling: Tailwind CSS & Shadcn/Vue
- Database: MySQL

## Fitur Utama
- Manajemen Produk: Implementasi CRUD (Create, Read, Update, Delete) produk bunga.
- Kategori: Pengelompokan produk berdasarkan jenis bunga.
- Sistem Keranjang: Manajemen belanjaan pengguna sebelum checkout.
- Dashboard Admin: untuk pengelola toko.
- Responsive Design: Optimasi tampilan untuk perangkat desktop dan mobile.

## Cara Instalasi Lokal

1. Clone repository ini:
   git clone https://github.com/abingl/shop_yacolju_florist.git
   cd shop_yacolju_florist

2. Instal dependensi PHP dan JavaScript:
   composer install
   npm install

3. Konfigurasi Environment:
   - Copy .env.example menjadi .env
   - Sesuaikan konfigurasi database pada file .env
   - Jalankan perintah: php artisan migrate/php artisan key:generate

4. Migrasi Database:
   php artisan migrate --seed

5. Jalankan Aplikasi:
   - Jalankan compiler frontend: npm run dev
   - Jalankan server backend: php artisan serve
   - bisa juga jalanin keduanya: composer run dev

---
Dibuat oleh: abil
