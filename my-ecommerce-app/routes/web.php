<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController; // <-- Add this import at the top
use App\Http\Controllers\CartController; // <-- Add this import
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminController; // <-- We will create this controller later

// <--- Public Routes --->
// SHOP Route
Route::get('/shop', [ProductController::class, 'shop'])->name('shop.index');

// CART Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::patch('/cart/{rowId}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/add', [CartController::class, 'store'])->name('cart.store');
Route::delete('/cart/remove/{rowId}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/cart/summary', [CartController::class, 'cartSummary'])->name('cart.summary');


// Welcome Route
Route::get('/', function () {
    return view('welcome');
});

// <--- Regular User Routes --->

// Regular Dashboard Route
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile Management Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Authenticated routes (regular user features + checkout)
Route::middleware('auth')->group(function () {
    // Checkout routes (available to any logged-in user)
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/checkout/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // User order routes (personal orders)
    Route::get('/orders', [CheckoutController::class, 'orders'])->name('orders.index');
    Route::get('/orders/{order}', [CheckoutController::class, 'show'])->name('orders.show');
    Route::delete('/orders/{order}', [CheckoutController::class, 'destroy'])->name('orders.destroy');

    // === ADMIN ROUTES ===
    // Group admin routes under both 'auth' and 'admin' middleware and prefix URLs with /admin
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        // Admin Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Product Management (URLs: /admin/products... ; route names: admin.products.*)
        Route::resource('products', ProductController::class);

        // Category Management (URLs: /admin/categories... ; route names: admin.categories.*)
        Route::resource('categories', CategoryController::class);

        // Order Management
        Route::get('/orders', [AdminController::class, 'orders'])->name('orders.index');
        Route::get('/orders/{order}', [AdminController::class, 'showOrder'])->name('orders.show');
        Route::patch('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.updateStatus');

        // (User management routes can be added here if AdminController implements them)
    });
});

require __DIR__.'/auth.php';
