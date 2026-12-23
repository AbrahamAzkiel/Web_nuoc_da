<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\FavoriteProductController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuickOrderController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

// Các endpoint storefront dùng URL ổn định không có tiền tố ngôn ngữ.
Route::get('/', [IndexController::class, 'index'])->name('home');
Route::get('/danh-muc/{slug}', [CatalogController::class, 'show'])->name('catalog');
Route::get('/san-pham/{slug}', [ProductController::class, 'show'])->name('product');
Route::post('/dat-hang-nhanh', [QuickOrderController::class, 'store'])->name('quick-order.store');

// Các trang cửa hàng được thêm tiền tố ngôn ngữ và chuyển ngôn ngữ tự động.
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
], function () {
    Route::controller(CatalogController::class)->group(function () {
        Route::get('catalog-load-more/{category}', 'loadMore')->name('catalog-load-more');
    });

    // Danh sách yêu thích được lưu trong cookie trình duyệt.
    Route::controller(FavoriteProductController::class)->group(function () {
        Route::get('/favorites', 'index')->name('favorites');
        Route::post('/favorites/{product}', 'toggle')->name('favorites.toggle');
    });

    // Giỏ hàng được lưu trong cookie; các route cho phép thêm/sửa/xóa hàng.
    Route::controller(CartController::class)->group(function () {
        Route::get('/cart', 'index')->name('cart');
        Route::post('/cart/products', 'store')->name('cart.products.store');
        Route::patch('/cart/products/{product}', 'update')->name('cart.products.update');
        Route::delete('/cart/products/{product}', 'destroy')->name('cart.products.destroy');
    });
});

// Khu vực tài khoản chỉ dành cho người dùng đã đăng nhập và xác minh email.
Route::get('/dashboard', function () {
    return view('TongQuan');
})->middleware(['auth', 'verified'])->name('dashboard');

// Các thao tác xem/sửa hồ sơ và xóa tài khoản yêu cầu đăng nhập.
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
