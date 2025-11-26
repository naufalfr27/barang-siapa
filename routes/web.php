<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\API\MidtransController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SellerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| RUTE PUBLIK (Bisa diakses Guest & User)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/search', [HomeController::class,'search'])->name('search');
Route::get('/product/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/category', [HomeController::class,'filterCategory'])->name('filter.category');

Route::get('/seller/{user}', [SellerController::class, 'show'])->name('seller.show');

// Route Khusus Webhook Midtrans (Tanpa Login)
Route::post('/midtrans-callback', [MidtransController::class, 'callback']);


/*
|--------------------------------------------------------------------------
| RUTE USER (Wajib Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::delete('/products-images/{productImage}', [ProductController::class, 'destroyImage'])->name('product-images.destroy');

    Route::get('/jual-barang', [ProductController::class, 'create'])->name('products.create');
    Route::post('/jual-barang', [ProductController::class, 'store'])->name('products.store');

    Route::get('/cart', [CartController::class, 'index'])->name('carts.index');
    Route::post('/cart/{product}', [CartController::class, 'store'])->name('carts.store');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('carts.destroy');

    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/{transaction}', [CheckoutController::class, 'show'])->name('checkout.show');

    Route::get('/history', [HistoryController::class, 'index'])->name('histories.index');
    
    Route::post('/reviews/{detail}', [ReviewController::class, 'store'])->name('reviews.store');

    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{conversation}', [ChatController::class, 'store'])->name('chat.store');
    
    Route::get('/chat/start/{product}', [ChatController::class, 'startChat'])->name('chat.start');
});

/*
|--------------------------------------------------------------------------
| RUTE ADMIN (Wajib Login & Role Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'Role.Check:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::delete('admin/users/{user}', [DashboardController::class,'destroyUser'])->name('admin.users.destroy');

    Route::get('/admin/products-verify', [AdminProductController::class,'index'])->name('admin.products.index');
    Route::get('/admin/products-verify/{product}', [AdminProductController::class,'show'])->name('admin.products.show');
    Route::post('/admin/products-verify/{product}/approve', [AdminProductController::class,'approve'])->name('admin.products.approve');
    Route::post('/admin/products-verify/{product}/reject', [AdminProductController::class,'reject'])->name('admin.products.reject');
});

/*
|--------------------------------------------------------------------------
| RUTE AUTENTIKASI (Bawaan Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
