<?php

namespace App\Http\Controllers;

use App\Actions\FavoriteProducts;
use App\Helpers\Breadcrumbs;
use App\Models\Product;
use App\Repositories\FavoriteProductsRepository;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/** Hiển thị danh sách yêu thích và xử lý bật/tắt trạng thái yêu thích của sản phẩm. */
class FavoriteProductController extends Controller
{
    /** Dựng trang các sản phẩm người dùng đã lưu trong cookie yêu thích. */
    public function index(Request $request, Breadcrumbs $breadcrumbs, FavoriteProductsRepository $favoriteRepository): View
    {
        $breadcrumbs->add(__('Favorite'));
        return view('TrangChu.pages.storefront.YeuThich', [
            'title' => __('Favorite products'),
            'breadcrumbs' => $breadcrumbs->crumbs(),
            'favoriteProducts' => $favoriteRepository->getFavorite($request),
        ]);
    }

    /** Đổi trạng thái yêu thích; yêu cầu thường sẽ quay lại trang trước. */
    public function toggle(Product $product, Request $request, FavoriteProducts $favoriteProducts)
    {
        $response = $favoriteProducts->toggle($product, $request);

        return $request->expectsJson() ? $response : back();
    }
}
