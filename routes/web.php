<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\CategoryBannerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\PromoReviewUserController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PaymentController;
use App\Livewire\CartPage;
use App\Livewire\CatalogPage;
use App\Livewire\CheckoutPage;
use App\Livewire\ProductDetail;
use Illuminate\Support\Facades\Route;

// Public media fallback for Storage::disk('public')
Route::get('/media/{path}', [MediaController::class, 'publicFile'])
    ->where('path', '.*')
    ->name('media.public');

// Storefront
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', CatalogPage::class)->name('catalog.index');
Route::get('/produk/{slug}', ProductDetail::class)->name('products.show');
Route::get('/keranjang', CartPage::class)->name('cart.index');

// Auth
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Authenticated Customer Routes
Route::middleware('auth')->group(function (): void {
    Route::get('/checkout', CheckoutPage::class)->name('checkout.index');

    Route::get('/pesanan/{orderNumber}/bayar', [PaymentController::class, 'show'])->name('orders.pay');
    Route::post('/pesanan/{orderNumber}/bukti', [PaymentController::class, 'uploadProof'])->name('orders.proof');
    Route::post('/pesanan/{orderNumber}/simulasi', [PaymentController::class, 'simulateMidtrans'])->name('orders.simulate');

    Route::prefix('/akun')->name('account.')->group(function (): void {
        Route::get('/', [AccountController::class, 'profile'])->name('profile');
        Route::put('/profil', [AccountController::class, 'updateProfile'])->name('profile.update');
        Route::put('/password', [AccountController::class, 'updatePassword'])->name('password.update');

        Route::get('/alamat', [AccountController::class, 'addresses'])->name('addresses');
        Route::post('/alamat', [AccountController::class, 'storeAddress'])->name('addresses.store');
        Route::delete('/alamat/{address}', [AccountController::class, 'deleteAddress'])->name('addresses.destroy');
        Route::get('/wilayah/kota/{provinceId}', [AccountController::class, 'citiesByProvince'])->name('regions.cities');

        Route::get('/pesanan', [AccountController::class, 'orders'])->name('orders');
        Route::get('/pesanan/{orderNumber}', [AccountController::class, 'showOrder'])->name('orders.show');
        Route::post('/pesanan/{orderNumber}/konfirmasi', [AccountController::class, 'confirmOrder'])->name('orders.confirm');

        Route::get('/wishlist', [AccountController::class, 'wishlist'])->name('wishlist');
        Route::delete('/wishlist/{wishlist}', [AccountController::class, 'removeWishlist'])->name('wishlist.destroy');
    });
});

// Admin Panel
Route::middleware(['auth', 'admin'])->prefix('/admin')->name('admin.')->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('/produk', AdminProductController::class)
        ->parameters(['produk' => 'product'])
        ->names('products')
        ->except(['show']);

    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/pesanan/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/pesanan/{order}/verifikasi', [AdminOrderController::class, 'verifyManualPayment'])->name('orders.verify');
    Route::get('/pesanan/{order}/label', [AdminOrderController::class, 'printLabel'])->name('orders.label');
    Route::delete('/pesanan/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');

    Route::get('/kategori', [CategoryBannerController::class, 'categories'])->name('categories.index');
    Route::post('/kategori', [CategoryBannerController::class, 'storeCategory'])->name('categories.store');
    Route::put('/kategori/{category}', [CategoryBannerController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/kategori/{category}', [CategoryBannerController::class, 'destroyCategory'])->name('categories.destroy');

    Route::get('/banner', [CategoryBannerController::class, 'banners'])->name('banners.index');
    Route::post('/banner', [CategoryBannerController::class, 'storeBanner'])->name('banners.store');
    Route::patch('/banner/{banner}/toggle', [CategoryBannerController::class, 'toggleBanner'])->name('banners.toggle');
    Route::delete('/banner/{banner}', [CategoryBannerController::class, 'destroyBanner'])->name('banners.destroy');

    Route::get('/promo', [PromoReviewUserController::class, 'promos'])->name('promos.index');
    Route::post('/promo', [PromoReviewUserController::class, 'storePromo'])->name('promos.store');
    Route::patch('/promo/{promo}/toggle', [PromoReviewUserController::class, 'togglePromo'])->name('promos.toggle');
    Route::delete('/promo/{promo}', [PromoReviewUserController::class, 'destroyPromo'])->name('promos.destroy');

    Route::get('/ulasan', [PromoReviewUserController::class, 'reviews'])->name('reviews.index');
    Route::post('/ulasan/{review}/balas', [PromoReviewUserController::class, 'replyReview'])->name('reviews.reply');
    Route::patch('/ulasan/{review}/sembunyikan', [PromoReviewUserController::class, 'toggleHideReview'])->name('reviews.hide');

    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/ekspor', [ReportController::class, 'exportCsv'])->name('reports.export');

    Route::get('/pengguna', [PromoReviewUserController::class, 'users'])->name('users.index');
    Route::patch('/pengguna/{user}/peran', [PromoReviewUserController::class, 'toggleUserRole'])->name('users.role');
});
