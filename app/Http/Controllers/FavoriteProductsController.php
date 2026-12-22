<?php

namespace App\Http\Controllers;

use App\Actions\FavoriteProducts;
use App\Models\Product;
use App\Repositories\FavoriteProductsRepository;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FavoriteProductsController extends Controller
{
    public function index(Request $request, FavoriteProductsRepository $favorites): JsonResponse|View
    {
        $summary = $favorites->summary($request);

        if ($this->expectsJson($request)) {
            return response()->json($summary);
        }

        return view('favorites.index', [
            'favoriteIds' => $summary['ids'],
            'products' => $summary['products'],
        ]);
    }

    public function toggle(
        Request $request,
        Product $product,
        FavoriteProducts $favorites,
    ): JsonResponse|RedirectResponse {
        $result = $favorites->toggle($request, $product);

        if (! $this->expectsJson($request)) {
            return redirect()->back()->with(
                'status',
                $result['is_favorite'] ? 'Đã thêm vào danh sách yêu thích.' : 'Đã xóa khỏi danh sách yêu thích.',
            );
        }

        return response()->json($result);
    }

    private function expectsJson(Request $request): bool
    {
        return $request->is('api/*') || $request->expectsJson();
    }
}
