<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\QuantityTypeController;
use App\Http\Controllers\Admin\ShopCatalogController;
use App\Http\Controllers\Admin\ShopController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/order', [OrderController::class, 'create'])->name('orders.create');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('shops', ShopController::class)->except(['show', 'destroy']);
    Route::patch('shops/{shop}/toggle', [ShopController::class, 'toggle'])->name('shops.toggle');

    Route::get('shops/{shop}/catalog', [ShopCatalogController::class, 'index'])->name('shops.catalog.index');
    Route::post('shops/{shop}/catalog', [ShopCatalogController::class, 'store'])->name('shops.catalog.store');
    Route::put('shops/{shop}/catalog', [ShopCatalogController::class, 'update'])->name('shops.catalog.update');
    Route::delete('shops/{shop}/catalog/{shopProduct}', [ShopCatalogController::class, 'destroy'])->name('shops.catalog.destroy');

    Route::resource('products', ProductController::class)->except(['show', 'destroy']);
    Route::patch('products/{product}/toggle', [ProductController::class, 'toggle'])->name('products.toggle');

    Route::resource('categories', CategoryController::class)->except(['show', 'destroy']);
    Route::patch('categories/{category}/toggle', [CategoryController::class, 'toggle'])->name('categories.toggle');

    Route::resource('quantity-types', QuantityTypeController::class)->except(['show', 'destroy']);
    Route::patch('quantity-types/{quantity_type}/toggle', [QuantityTypeController::class, 'toggle'])->name('quantity-types.toggle');
});
