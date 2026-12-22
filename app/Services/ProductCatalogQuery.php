<?php

namespace App\Services;

use App\Http\Requests\CatalogFilterRequest;
use App\Models\Category;
use App\Support\PriceCalculator;
use Illuminate\Database\Eloquent\Builder;

class ProductCatalogQuery
{
    public function __construct(private readonly PriceCalculator $prices) {}

    public function apply(Builder $query, CatalogFilterRequest $request, ?Category $category = null): Builder
    {
        $query->where('is_active', true);

        $filters = $request->validated();

        if (array_key_exists('featured', $filters)) {
            $query->where('is_featured', $filters['featured']);
        }

        if ($category !== null) {
            $query->whereHas('categories', fn (Builder $categories) => $categories->whereKey($category->getKey()));
        }

        $search = trim((string) $request->validated('search', ''));

        if ($search !== '') {
            $query->where(function (Builder $searchQuery) use ($search): void {
                $searchQuery
                    ->where('name', 'like', '%'.$search.'%')
                    ->orWhere('summary', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%')
                    ->orWhere('sku', 'like', '%'.$search.'%');
            });
        }

        $minimumPrices = [];
        $maximumPrices = [];
        $range = $request->validated('price');

        if (is_string($range) && preg_match('/^(\d{1,10}(?:\.\d{1,2})?)_(\d{1,10}(?:\.\d{1,2})?)$/', $range, $matches)) {
            $minimumPrices[] = $this->prices->toMinorUnits($matches[1]);
            $maximumPrices[] = $this->prices->toMinorUnits($matches[2]);
        }

        $minimum = $request->validated('min_price');
        $maximum = $request->validated('max_price');

        if (is_string($minimum) && $minimum !== '') {
            $minimumPrices[] = $this->prices->toMinorUnits($minimum);
        }

        if (is_string($maximum) && $maximum !== '') {
            $maximumPrices[] = $this->prices->toMinorUnits($maximum);
        }

        $minimumPrice = $minimumPrices === [] ? null : max($minimumPrices);
        $maximumPrice = $maximumPrices === [] ? null : min($maximumPrices);

        if ($minimumPrice !== null || $maximumPrice !== null) {
            $query->whereHas('variants', fn (Builder $variants) => $this->applyPriceRange(
                $variants,
                $minimumPrice,
                $maximumPrice,
            ));
        }

        match ($request->validated('sort')) {
            'price_asc' => $query->orderByRaw($this->startingPriceSql().' IS NULL')->orderByRaw($this->startingPriceSql().' asc')->orderBy('id'),
            'price_desc' => $query->orderByRaw($this->startingPriceSql().' IS NULL')->orderByRaw($this->startingPriceSql().' desc')->orderBy('id'),
            'newest' => $query->orderByDesc('created_at')->orderByDesc('id'),
            'oldest' => $query->orderBy('created_at')->orderBy('id'),
            default => $query->orderBy('sort_order')->orderBy('name'),
        };

        return $query;
    }

    private function applyPriceRange(Builder $variants, ?int $minimum, ?int $maximum): void
    {
        $variants->where('is_active', true)
            ->whereNotNull('price')
            ->when($minimum !== null, fn (Builder $query) => $query->whereRaw('(COALESCE(sale_price, price) * 100) >= ?', [$minimum]))
            ->when($maximum !== null, fn (Builder $query) => $query->whereRaw('(COALESCE(sale_price, price) * 100) <= ?', [$maximum]));
    }

    private function startingPriceSql(): string
    {
        return '(SELECT MIN(COALESCE(product_variants.sale_price, product_variants.price)) FROM product_variants WHERE product_variants.product_id = products.id AND product_variants.is_active = 1 AND product_variants.price IS NOT NULL)';
    }
}
