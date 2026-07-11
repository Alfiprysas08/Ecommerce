<?php

// Import controller yang digunakan
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Route halaman utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Route produk berdasarkan kategori
Route::get('/categories/{productCategory:slug}', [HomeController::class, 'category'])
    ->name('category.products');

// Route keranjang belanja
Route::resource('cart', CartController::class);

// Route checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');

// Route halaman produk
Route::get('/products', function () {
    return view('product');
});

// Route detail produk
Route::get('/product-detail/{slug}', [HomeController::class, 'productDetails'])->name('product.detail');

// Route khusus admin
Route::middleware(['auth', 'admin'])->group(function () {

    // Dashboard admin
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Manajemen data admin
    Route::prefix('admin')->middleware('admin')->group(function () {

        // CRUD produk
        Route::resource('products', ProductController::class);

        // CRUD kategori produk
        Route::resource('product-categories', ProductCategoryController::class);

        // Update status pesanan
        Route::post('orders/{order}/update-status', [OrderController::class, 'update'])
            ->name('orders.updateStatus');
    });
});

// Route yang hanya dapat diakses setelah login
Route::middleware('auth')->group(function () {

    // Membuat pesanan
    Route::post('make-order', [OrderController::class, 'store'])->name('make.order');

    // Transaksi berhasil
    Route::get('/order-success/{order_number}', [OrderController::class, 'success'])->name('order.success');

    // Riwayat pesanan
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/order/{order_number}', [OrderController::class, 'show'])->name('order.show');

    // Pengelolaan profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route autentikasi Laravel
require __DIR__.'/auth.php';
