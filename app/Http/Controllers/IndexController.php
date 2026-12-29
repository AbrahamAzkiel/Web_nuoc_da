<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ShopSetting;
use App\Repositories\CategoryRepository;
use Illuminate\Contracts\View\View;

/** Chuẩn bị dữ liệu danh mục và sản phẩm để hiển thị trang chủ cửa hàng đá. */
class IndexController extends Controller
{
    /** Hiển thị trang chủ cùng danh sách sản phẩm nổi bật và nội dung SEO. */
    public function index(CategoryRepository $categoryRepository): View
    {
        $danhMucMenu = $categoryRepository->catalogRootCats();
        $sanPhamNoiBat = Product::query()
            ->where('active', true)
            ->where('slug', 'like', 'da-%')
            ->orderBy('id')
            ->limit(8)
            ->get();

        return view('TrangChu.pages.storefront.TrangChu', [
            'title' => config('ice_shop.name') . ' | Nước đá theo nhu cầu',
            'metaDescription' => 'Chọn loại nước đá, xem quy cách và gửi yêu cầu giao hàng trực tuyến. Cửa hàng sẽ xác nhận thông tin trước khi chốt đơn.',
            'danhMucMenu' => $danhMucMenu,
            'sanPhamNoiBat' => $sanPhamNoiBat,
            'shopSettings' => ShopSetting::current(),
        ]);
    }
}
