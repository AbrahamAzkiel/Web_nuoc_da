<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;

/** Chuẩn bị dữ liệu danh mục và sản phẩm để hiển thị trang chủ cửa hàng đá. */
class IndexController extends Controller
{
    /** Hiển thị trang chủ cùng danh sách sản phẩm nổi bật và nội dung SEO. */
    public function index(): View
    {
        $danhMucMenu = Category::query()
            ->root()
            ->orderBy('order')
            ->get();
        $sanPhamNoiBat = Product::query()
            ->where('active', true)
            ->orderBy('price')
            ->get();

        return view('TrangChu', [
            'title' => config('app.name') . ' | Nước đá theo nhu cầu',
            'metaDescription' => 'Chọn loại nước đá, xem quy cách và gửi yêu cầu giao hàng trực tuyến. Cửa hàng sẽ xác nhận thông tin trước khi chốt đơn.',
            'danhMucMenu' => $danhMucMenu,
            'sanPhamNoiBat' => $sanPhamNoiBat,
        ]);
    }
}
