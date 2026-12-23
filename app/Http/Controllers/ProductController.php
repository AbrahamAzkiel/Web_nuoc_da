<?php

namespace App\Http\Controllers;

use App\Repositories\ProductPageRepository;
use Illuminate\Contracts\View\View;

/** Tìm sản phẩm theo đường dẫn và hiển thị trang chi tiết. */
class ProductController extends Controller
{
    /** Hiển thị sản phẩm đang hoạt động theo slug. */
    public function show(string $slug, ProductPageRepository $productRepository): View
    {
        $product = $productRepository->getProduct($slug);
        if (!$product) {
            abort(404);
        }

        return view('ChiTietSanPham', [
            'title' => $product->name,
            'product' => $product,
            'breadcrumbs' => $productRepository->breadcrumbs($product)->crumbs(),
        ]);
    }

    /** Nạp thông tin sản phẩm liên quan; trả trang 404 nếu slug không tồn tại. */
    public function __invoke(string $slug, ProductPageRepository $productRepository): View
    {
        $product = $productRepository->getProduct($slug);
        if (!$product) {
            abort(404);
        }
        return view('ChiTietSanPham', [
            'title' => $product->name,
            'product' => $product,
            'breadcrumbs' => $productRepository->breadcrumbs($product)->crumbs()
        ]);
    }
}
