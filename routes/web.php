<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\CartController;

use Inertia\Inertia;

// Halaman Landing Page Utama
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/tentang', function () {
    return Inertia::render('Frontend/Tentang');
});
Route::get('/hubungi', function () {
    return Inertia::render('Frontend/Hubungi');
});

// Tetapkan rute resource lainnya tetap ada untuk backend
Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::resource('/category', CategoryController::class)->names('Backend.Category');
    Route::resource('/product', ProductController::class)->names('Backend.Product');
    Route::resource('/order', OrderController::class)->names('Backend.Order');


    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::get('/orders', [OrderController::class, 'index'])->name('Frontend.orders.index');
});
// Route::inertia('/', 'Welcome', [
//     'canRegister' => Features::enabled(Features::registration()),
// ])->name('home');

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::inertia('dashboard', 'Dashboard')->name('dashboard');
// });

// Route::resource('/category', CategoryController::class)->names('Backend.Category');

// Route::resource('/product', ProductController::class)->names('Backend.Product');

// Route::resource('/order', OrderController::class)->names('Backend.Order');



require __DIR__ . '/settings.php';
