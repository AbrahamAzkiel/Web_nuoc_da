<?php

namespace App\Actions;

use App\Models\Product;
use App\Repositories\FavoriteProductsRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class FavoriteProducts
{
    public function __construct(private readonly FavoriteProductsRepository $favorites) {}

    public function toggle(Request $request, Product $product): array
    {
        abort_unless($product->is_active, 404);

        $ids = $this->favorites->readIds($request);

        if (in_array($product->id, $ids, true)) {
            $ids = array_values(array_filter($ids, fn (int $id): bool => $id !== $product->id));
            $isFavorite = false;
        } else {
            $ids[] = $product->id;
            $isFavorite = true;
        }

        Cookie::queue('favoriteProducts', json_encode(array_values($ids), JSON_THROW_ON_ERROR), 99999);

        return ['ids' => $ids, 'count' => count($ids), 'is_favorite' => $isFavorite];
    }
}
