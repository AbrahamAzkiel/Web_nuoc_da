<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BusinessPagesController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FavoriteProductsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/gioi-thieu', AboutController::class)->name('about');
Route::get('/lien-he', ContactController::class)->name('contact');
Route::get('/san-pham', [ProductController::class, 'index'])->name('products.index');
Route::get('/bang-gia', [ProductController::class, 'priceList'])->name('prices');
Route::get('/san-pham/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/catalog/{category:slug}', [CategoryController::class, 'index'])->name('catalog');
Route::get('/quy-trinh', [BusinessPagesController::class, 'process'])->name('process');
Route::get('/khu-vuc-giao-hang', [BusinessPagesController::class, 'deliveryAreas'])->name('delivery-areas');

Route::get('/gio-hang', [CartController::class, 'index'])->name('cart.index');
Route::post('/gio-hang/items', [CartController::class, 'store'])->name('cart.store');
Route::patch('/gio-hang/items/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/gio-hang/items/{product}', [CartController::class, 'destroy'])->name('cart.destroy');

Route::get('/yeu-thich', [FavoriteProductsController::class, 'index'])->name('favorites.index');
Route::post('/yeu-thich/{product}', [FavoriteProductsController::class, 'toggle'])->name('favorites.toggle');

Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');
Route::get('/dat-hang/thanh-cong', [OrderController::class, 'confirmation'])->name('checkout.success');

Route::middleware('auth')->group(function (): void {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});

Route::prefix('api')->group(function () {
    Route::get('/products', [ProductController::class, 'index'])->name('api.products.index');
    Route::get('/products/{slug}', [ProductController::class, 'show'])->name('api.products.show');
    Route::get('/categories', [CategoryController::class, 'list'])->name('api.categories.index');
    Route::get('/catalog/{category:slug}', [CategoryController::class, 'index'])->name('api.catalog.index');
    Route::get('/catalog-load-more/{category:slug}', [CategoryController::class, 'loadMore'])->name('api.catalog.load-more');

    Route::get('/cart', [CartController::class, 'index'])->name('api.cart.index');
    Route::post('/cart/items', [CartController::class, 'store'])->name('api.cart.store');
    Route::patch('/cart/items/{product}', [CartController::class, 'update'])->name('api.cart.update');
    Route::delete('/cart/items/{product}', [CartController::class, 'destroy'])->name('api.cart.destroy');

    Route::get('/favorites', [FavoriteProductsController::class, 'index'])->name('api.favorites.index');
    Route::post('/favorites/{product}', [FavoriteProductsController::class, 'toggle'])->name('api.favorites.toggle');

    Route::middleware('guest')->group(function () {
        Route::post('/register', [AuthController::class, 'register'])->name('api.register');
        Route::post('/login', [AuthController::class, 'login'])->name('api.login');
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('api.password.email');
        Route::get('/reset-password/{token}', [AuthController::class, 'passwordResetForm'])->name('api.password.reset.form');
        Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('api.password.reset.update');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
        Route::get('/profile', [ProfileController::class, 'show'])->name('api.profile.show');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('api.profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('api.profile.destroy');
        Route::put('/password', [ProfileController::class, 'updatePassword'])->name('api.password.change');

        Route::get('/verify-email', [AuthController::class, 'verificationNotice'])->name('api.verification.notice');
        Route::get('/verify-email/{id}/{hash}', [AuthController::class, 'verifyEmail'])
            ->middleware('signed')
            ->name('api.verification.verify');
        Route::post('/email/verification-notification', [AuthController::class, 'sendVerificationNotification'])
            ->middleware('throttle:6,1')
            ->name('api.verification.send');

        Route::post('/checkout', [OrderController::class, 'store'])->name('api.checkout');
        Route::get('/orders', [OrderController::class, 'index'])->name('api.orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('api.orders.show');
    });
});

require __DIR__.'/auth.php';
