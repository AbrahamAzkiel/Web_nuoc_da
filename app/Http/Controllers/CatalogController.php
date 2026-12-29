<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Repositories\CatalogRepository;
use Illuminate\Contracts\View\View;

/** Điều phối trang danh mục và dữ liệu sản phẩm lấy theo bộ lọc. */
class CatalogController extends Controller
{
    /** Dựng trang danh mục với sản phẩm, giá, danh mục lân cận và đường dẫn điều hướng. */
    public function index(CatalogRepository $catalogRepository): View
    {
        $products = $catalogRepository->categoryProducts();

        return view('TrangChu.pages.storefront.DanhMuc', [
            'title' => $catalogRepository->category()->name,
            'breadcrumbs' => $catalogRepository->breadcrumbs()->crumbs(),
            'category' => $catalogRepository->category(),
            'categorySiblings' => $catalogRepository->getChildrenOrSiblingsAndSelfCats(),
            'products' => $products,
            'prices' => $catalogRepository->prices(),
        ]);
    }

    /** Trả thêm sản phẩm ở dạng JSON để giao diện có thể tải tiếp danh sách. */
    public function loadMore(CatalogRepository $catalogRepository)
    {
        return ProductResource::collection($catalogRepository->categoryProducts()->getCollection());
    }
}
