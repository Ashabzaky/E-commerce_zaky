<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;

// Welcome Route (Landing Page)
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Home Route (Main Shop)
Route::get('/home', function () {
    return view('home');
})->name('home');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Category Routes
Route::get('/men', function () {
    $products = App\Models\Product::where('category', 'men')
                                   ->where('is_active', true)
                                   ->orderBy('created_at', 'desc')
                                   ->get();
    return view('men', compact('products'));
})->name('men');

Route::get('/women', function () {
    $products = App\Models\Product::where('category', 'women')
                                   ->where('is_active', true)
                                   ->orderBy('created_at', 'desc')
                                   ->get();
    return view('women', compact('products'));
})->name('women');

Route::get('/kids', function () {
    $products = App\Models\Product::where('category', 'kids')
                                   ->where('is_active', true)
                                   ->orderBy('created_at', 'desc')
                                   ->get();
    return view('kids', compact('products'));
})->name('kids');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// Search Route
Route::get('/search', [SearchController::class, 'search'])->name('search');

// Product Routes
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.detail');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    // User Profile & Settings
    Route::get('/profile', function () {
        return view('profile', [
            'user' => Auth::user()
        ]);
    })->name('profile');

    Route::get('/settings', function () {
        return view('settings', [
            'user' => Auth::user()
        ]);
    })->name('settings');

    // Orders
    Route::get('/orders', function () {
        return view('orders', [
            'orders' => Auth::user()->orders
        ]);
    })->name('orders');
    
    Route::get('/orders/{id}', function ($id) {
        $order = Auth::user()->orders()->with('items')->findOrFail($id);
        return view('order-detail', compact('order'));
    })->name('orders.detail');
    
    Route::get('/orders/{id}/invoice', function ($id) {
        $order = Auth::user()->orders()->with('items')->findOrFail($id);
        return view('order-invoice', compact('order'));
    })->name('orders.invoice');
    
    Route::get('/orders/{id}/download-pdf', [OrderController::class, 'downloadPdf'])->name('orders.download.pdf');

    // Order Reviews
    Route::post('/orders/{id}/review', [ReviewController::class, 'store'])->name('orders.review.store');
    Route::put('/orders/{id}/review', [ReviewController::class, 'update'])->name('orders.review.update');

    // Checkout Process
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/order/success', [CheckoutController::class, 'success'])->name('order.success');

    Route::post('/set-checkout-intent', function() {
        session(['checkout_intended' => true]);
        return response()->json(['status' => 'success']);
    });
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
    
    // Orders Management
    Route::get('/orders', [App\Http\Controllers\AdminController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [App\Http\Controllers\AdminController::class, 'orderDetail'])->name('orders.detail');
    Route::post('/orders/{id}/update-status', [App\Http\Controllers\AdminController::class, 'updateOrderStatus'])->name('orders.update-status');
    
    // Users Management
    Route::get('/users', [App\Http\Controllers\AdminController::class, 'users'])->name('users');
    Route::get('/users/{id}', [App\Http\Controllers\AdminController::class, 'userDetail'])->name('users.detail');
    
    // Products Management
    Route::get('/products', [App\Http\Controllers\AdminController::class, 'products'])->name('products');
    Route::get('/products/create', [App\Http\Controllers\AdminController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [App\Http\Controllers\AdminController::class, 'storeProduct'])->name('products.store');
    Route::get('/products/{id}/edit', [App\Http\Controllers\AdminController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{id}', [App\Http\Controllers\AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{id}', [App\Http\Controllers\AdminController::class, 'deleteProduct'])->name('products.delete');
    Route::post('/products/{id}/toggle-status', [App\Http\Controllers\AdminController::class, 'toggleProductStatus'])->name('products.toggle-status');
    
    // Statistics
    Route::get('/statistics', [App\Http\Controllers\AdminController::class, 'statistics'])->name('statistics');
});
