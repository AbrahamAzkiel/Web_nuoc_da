<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogFilterRequest;
use App\Models\Product;
use App\Repositories\FavoriteProductsRepository;
use App\Services\ProductCatalogQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function priceList(Request $request, FavoriteProductsRepository $favorites): View
    {
        $products = Product::query()
            ->where('is_active', true)
            ->with(['categories', 'brand', 'variants' => fn ($variants) => $variants->where('is_active', true)])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(20);

        return view('products.prices', [
            'products' => $products,
            'favoriteIds' => $favorites->readIds($request),
        ]);
    }

    public function index(
        CatalogFilterRequest $request,
        ProductCatalogQuery $catalog,
        FavoriteProductsRepository $favorites,
    ): View|JsonResponse {
        $products = $catalog
            ->apply(Product::query()->with(['categories', 'brand', 'variants' => fn ($variants) => $variants->where('is_active', true)]), $request)
            ->paginate(12)
            ->withQueryString();

        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json($products);
        }

        return view('products.index', [
            'products' => $products,
            'favoriteIds' => $favorites->readIds($request),
        ]);
    }

    public function show(
        string $slug,
        Request $request,
        FavoriteProductsRepository $favorites,
    ): View|JsonResponse {
        $product = Product::query()
            ->where('is_active', true)
            ->with(['categories', 'brand', 'variants' => fn ($variants) => $variants->where('is_active', true)])
            ->where('slug', $slug)
            ->firstOrFail();

        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json(['data' => $product]);
        }

        return view('products.show', [
            'product' => $product,
            'favoriteIds' => $favorites->readIds($request),
        ]);
    }
}
