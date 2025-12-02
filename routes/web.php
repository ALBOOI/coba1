<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// Route keranjang & checkout
Route::post('/cart/add', [ProductController::class, 'addToCart'])->name('cart.add');
Route::get('/checkout', [ProductController::class, 'checkout'])->name('checkout');

Route::post('/checkout/process', [ProductController::class, 'processPayment'])->name('checkout.process');
Route::post('/cart/remove/{productId}', [ProductController::class, 'removeFromCart'])->name('cart.remove');
Auth::routes();
