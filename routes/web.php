<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockController;


// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index']);

// Resource Modules (Automatically creates products.index, products.create, etc.)
Route::resource('products', ProductController::class);
Route::resource('suppliers', SupplierController::class);

// Stock Management
Route::get('/stocks/create', [StockController::class, 'create'])->name('stocks.create');
Route::post('/stocks', [StockController::class, 'store'])->name('stocks.store');

// Logout
Route::post('/logout', function () {
    auth()->logout();
    return redirect('/');
})->name('logout');