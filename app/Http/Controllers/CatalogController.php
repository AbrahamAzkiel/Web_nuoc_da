<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Helpers\Breadcrumbs;
use App\Models\Category;
use App\Repositories\CatalogRepository;
use Illuminate\Contracts\View\View;

/** Điều phối trang danh mục và dữ liệu sản phẩm lấy theo bộ lọc. */
class CatalogController extends Controller
{
    /** Hiển thị danh mục được tìm theo slug và các sản phẩm đang hoạt động. */
    public function show(string $slug): View
    {
        $category = Category::query()->where('slug', $slug)->firstOrFail();
        $products = $category->products()
            ->where('active', true)
            ->orderBy('price')
            ->paginate(20);
        $breadcrumbs = new Breadcrumbs(collect());
        $breadcrumbs->add($category->name, route('catalog', $category->slug));
        $categorySiblings = $category->children;
        if ($categorySiblings->isEmpty()) {
            $categorySiblings = $category->siblingsAndSelf()->get();
        }

        return view('DanhMuc', [
            'title' => $category->name,
            'breadcrumbs' => $breadcrumbs->crumbs(),
            'category' => $category,
            'categorySiblings' => $categorySiblings,
            'products' => $products,
            'prices' => $products->getCollection()->pluck('price')->filter()->values()->all(),
        ]);
    }

    /** Dựng trang danh mục với sản phẩm, giá, danh mục lân cận và đường dẫn điều hướng. */
    public function index(CatalogRepository $catalogRepository): View
    {
        $products = $catalogRepository->categoryProducts();

        return view('DanhMuc', [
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
