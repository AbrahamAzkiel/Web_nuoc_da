<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CartCheckoutController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\FavoriteProductController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuickOrderController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

// Các trang cửa hàng được thêm tiền tố ngôn ngữ và chuyển ngôn ngữ tự động.
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localizationRedirect']
], function () {
    Route::controller(IndexController::class)->group(function () {
        Route::get('/', 'index')->name('home');
        // Gửi biểu mẫu đặt hàng nhanh từ trang chủ.
        Route::post('/dat-hang-nhanh', [QuickOrderController::class, 'store'])->name('quick-order.store');

        // Trang danh mục và endpoint trả thêm sản phẩm.
        Route::controller(CatalogController::class)->group(function () {
            Route::get('catalog/{category}', 'index')->name('catalog');
            Route::get('catalog-load-more/{category}', 'loadMore')->name('catalog-load-more');
        });

        // Trang chi tiết sản phẩm theo slug.
        Route::get('product/{slug}', ProductController::class)->name('product');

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
        Route::get('/cart/checkout', [CartCheckoutController::class, 'create'])->name('cart.checkout');
        Route::post('/cart/checkout', [CartCheckoutController::class, 'store'])->name('cart.checkout.store');
    });
});

// Khu vực tài khoản chỉ dành cho người dùng đã đăng nhập và xác minh email.
Route::get('/dashboard', function () {
    return view('TrangChu.pages.account.TongQuan');
})->middleware(['auth', 'verified'])->name('dashboard');

// Các thao tác xem/sửa hồ sơ và xóa tài khoản yêu cầu đăng nhập.
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
