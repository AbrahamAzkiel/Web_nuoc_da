<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use JsonException;

class FavoriteProductsRepository
{
    public function readIds(Request $request): array
    {
        $raw = $request->cookie('favoriteProducts');

        if ($raw === null || $raw === '') {
            return [];
        }

        try {
            $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw ValidationException::withMessages(['favorites' => 'The saved favorites are invalid.']);
        }

        if (! is_array($decoded)) {
            throw ValidationException::withMessages(['favorites' => 'The saved favorites are invalid.']);
        }

        $ids = [];

        foreach ($decoded as $productId) {
            if (! is_int($productId) || $productId < 1) {
                throw ValidationException::withMessages(['favorites' => 'The saved favorites contain an invalid item.']);
            }

            $ids[] = $productId;
        }

        return array_values(array_unique($ids));
    }

    public function summary(Request $request): array
    {
        $ids = $this->readIds($request);

        return [
            'ids' => $ids,
            'count' => count($ids),
            'products' => Product::query()
                ->whereIn('id', $ids)
                ->where('is_active', true)
                ->with(['categories', 'brand', 'variants' => fn ($variants) => $variants->where('is_active', true)])
                ->get(),
        ];
    }
}
