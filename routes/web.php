<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

// 1. Halaman Frontend (Bisa diakses siapa saja tanpa login)
Route::get('/', [FrontendController::class, 'index'])->name('home');

Route::get('/tentang', function () {
    return Inertia::render('Frontend/Tentang');
});

Route::get('/hubungi', function () {
    return Inertia::render('Frontend/Hubungi');
});

// 2. Rute Khusus Login (Auth & Verified)
Route::middleware(['auth', 'verified'])->group(function () {

    // --- LOGIC REDIRECT SAKTI ---
    // Jika User biasa (bukan admin) buka /dashboard, lempar ke Home
    Route::get('dashboard', function () {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('home');
        }
        return Inertia::render('Dashboard');
    })->name('dashboard');

    // --- FITUR USER (BELANJA) ---
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::get('/orders', [OrderController::class, 'index'])->name('Frontend.orders.index');

    // --- FITUR ADMIN (BACKEND) ---
    // Tambahin pengecekan role di sini kalau lo mau lebih ketat
    Route::resource('/category', CategoryController::class)->names('Backend.Category');
    Route::resource('/product', ProductController::class)->names('Backend.Product');
    Route::resource('/order', OrderController::class)->names('Backend.Order');
});

require __DIR__ . '/settings.php'; // Pastikan auth.php ada untuk handle login/register
