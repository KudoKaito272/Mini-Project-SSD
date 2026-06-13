<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('products.index'))->name('home');

Route::get('/products',           [ProductController::class,'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class,'show'])->name('products.show');

Route::middleware('guest')->group(function() {
    Route::get('/login',     [AuthController::class,'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class,'login']);
    Route::get('/register',  [AuthController::class,'showRegister'])->name('register');
    Route::post('/register', [AuthController::class,'register']);
});

Route::middleware('auth')->group(function() {
    Route::post('/logout', [AuthController::class,'logout'])->name('logout');

    Route::get('/profile',          [ProfileController::class,'show'])->name('profile.show');
    Route::put('/profile',          [ProfileController::class,'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class,'changePassword'])->name('profile.password');

    Route::get('/cart',                    [CartController::class,'index'])->name('cart.index');
    // FIX: checkout MUST come before {product} wildcard to avoid 404
    Route::post('/cart/checkout',          [CartController::class,'checkout'])->name('cart.checkout');
    Route::post('/cart/{product}',         [CartController::class,'add'])->name('cart.add');
    Route::delete('/cart/{productId}',     [CartController::class,'remove'])->name('cart.remove');
    Route::patch('/cart/{productId}',      [CartController::class,'updateQty'])->name('cart.updateQty');
    Route::delete('/cart',                 [CartController::class,'clear'])->name('cart.clear');

    Route::get('/orders',      [OrderController::class,'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class,'show'])->name('orders.show');
    Route::post('/orders/{id}/cancel', [OrderController::class,'cancel'])->name('orders.cancel');
});

Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function() {
    Route::get('/',                        [AdminController::class,'dashboard'])->name('dashboard');
    Route::get('/audit-logs',              [AdminController::class,'auditLogs'])->name('audit-logs');
    Route::get('/users',                   [AdminController::class,'users'])->name('users');
    Route::post('/users/{user}/toggle',    [AdminController::class,'toggleUser'])->name('users.toggle');
    Route::get('/orders',                  [AdminController::class,'orders'])->name('orders');
    Route::put('/orders/{order}/status',   [AdminController::class,'updateOrderStatus'])->name('orders.status');
    Route::get('/products',                [ProductController::class,'adminIndex'])->name('products.index');
    Route::get('/products/create',         [ProductController::class,'create'])->name('products.create');
    Route::post('/products',               [ProductController::class,'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class,'edit'])->name('products.edit');
    Route::put('/products/{product}',      [ProductController::class,'update'])->name('products.update');
    Route::delete('/products/{product}',   [ProductController::class,'destroy'])->name('products.destroy');
});
