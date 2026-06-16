<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| AUTH (JWT)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Auth\AuthController;

Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);

    Route::middleware('auth:api')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('profile', [AuthController::class, 'profile']);
    });
});


/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Dashboard\DashboardController;

Route::middleware('auth:api')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
});


/*
|--------------------------------------------------------------------------
| MASTER DATA (CRUD)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Master\UserController;
use App\Http\Controllers\Master\RoleController;
use App\Http\Controllers\Master\CategoryController;
use App\Http\Controllers\Master\ProductController;
use App\Http\Controllers\Master\CustomerController;
use App\Http\Controllers\Master\SupplierController;

Route::middleware('auth:api')->prefix('master')->group(function () {

    Route::apiResource('users', UserController::class);
    Route::apiResource('roles', RoleController::class);
    Route::apiResource('categories', CategoryController::class);
    Route::apiResource('products', ProductController::class);
    Route::apiResource('customers', CustomerController::class);
    Route::apiResource('suppliers', SupplierController::class);
});


/*
|--------------------------------------------------------------------------
| TRANSACTIONS (POS CORE)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Transaction\PurchaseController;
use App\Http\Controllers\Transaction\SaleController;
use App\Http\Controllers\Transaction\CheckoutController;
use App\Http\Controllers\Transaction\PaymentController;
use App\Http\Controllers\Transaction\StockMovementController;

Route::middleware('auth:api')->prefix('transaction')->group(function () {

    Route::apiResource('purchases', PurchaseController::class);
    Route::apiResource('sales', SaleController::class);
    Route::apiResource('payments', PaymentController::class);
    Route::apiResource('stock-movements', StockMovementController::class);

    Route::post('checkout', [CheckoutController::class, 'store']);
});


/*
|--------------------------------------------------------------------------
| REPORT
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Report\ReportController;

Route::middleware('auth:api')->prefix('report')->group(function () {

    Route::get('sales', [ReportController::class, 'sales']);
    Route::get('purchases', [ReportController::class, 'purchases']);
    Route::get('stock', [ReportController::class, 'stock']);
    Route::get('profit', [ReportController::class, 'profit']);
});


/*
|--------------------------------------------------------------------------
| SETTING
|--------------------------------------------------------------------------
*/
// use App\Http\Controllers\Setting\SettingController;

// Route::middleware('auth:api')->prefix('setting')->group(function () {

//     // Route::get('/', [SettingController::class, 'index']);
//     // Route::post('/', [SettingController::class, 'update']);
// });