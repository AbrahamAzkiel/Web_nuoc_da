<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogFilterRequest;
use App\Models\Category;
use App\Models\Product;
use App\Repositories\FavoriteProductsRepository;
use App\Services\ProductCatalogQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function list(): JsonResponse
    {
        return response()->json([
            'data' => Category::query()
                ->whereNull('parent_id')
                ->with(['children' => fn ($children) => $children->orderBy('sort_order')])
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function index(
        CatalogFilterRequest $request,
        Category $category,
        ProductCatalogQuery $catalog,
        FavoriteProductsRepository $favorites,
    ): JsonResponse|View {
        $products = $catalog
            ->apply(Product::query()->with(['categories', 'brand', 'variants' => fn ($variants) => $variants->where('is_active', true)]), $request, $category)
            ->paginate(20)
            ->withQueryString();

        $categoryOptions = $category->children;

        if ($categoryOptions->isEmpty()) {
            $categoryOptions = Category::query()
                ->where('parent_id', $category->parent_id)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();
        }

        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json([
                'category' => $category,
                'categoryOptions' => $categoryOptions,
                'products' => $products,
            ]);
        }

        $breadcrumbs = [];

        if ($category->parent !== null) {
            $breadcrumbs[] = [
                'title' => $category->parent->name,
                'url' => route('catalog', $category->parent->slug),
            ];
        }

        $breadcrumbs[] = ['title' => $category->name, 'url' => null];

        return view('categories.index', [
            'category' => $category,
            'categoryOptions' => $categoryOptions,
            'breadcrumbs' => $breadcrumbs,
            'products' => $products,
            'favoriteIds' => $favorites->readIds($request),
        ]);
    }

    public function loadMore(
        CatalogFilterRequest $request,
        Category $category,
        ProductCatalogQuery $catalog,
    ): JsonResponse {
        $products = $catalog
            ->apply(Product::query()->with(['categories', 'variants' => fn ($variants) => $variants->where('is_active', true)]), $request, $category)
            ->paginate(20)
            ->withQueryString();

        return response()->json($products);
    }
}
