<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Master\ProductController;
use App\Http\Controllers\Transaction\CheckoutController;
use App\Http\Controllers\Transaction\PaymentController;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('products.index'))->name('home');

/*
|--------------------------------------------------------------------------
| PRODUCTS
|--------------------------------------------------------------------------
*/
Route::get('/products', [ProductController::class, 'productList'])
    ->name('products.index');

Route::get('/product/{id}', [ProductController::class, 'productShow'])
    ->name('product.show');

/*
|--------------------------------------------------------------------------
| CHECKOUT (FIXED HERE)
|--------------------------------------------------------------------------
*/
Route::post('/checkout/{id}', [CheckoutController::class, 'checkout'])
    ->name('checkout');   // ✅ FIXED

/*
|--------------------------------------------------------------------------
| VERIFY PAYMENT
|--------------------------------------------------------------------------
*/
Route::post('/verify-transaction', [PaymentController::class, 'verifyTransaction'])
    ->name('verify.transaction');