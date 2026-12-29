<?php

namespace App\Repositories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DatabaseProductRepository implements ProductRepository
{
    private Collection $filters;

    private array $prices = ['min_price' => 0, 'max_price' => 0];

    public function search(array $params, int $perPage): LengthAwarePaginator
    {
        $page = max(1, (int) Arr::get($params, 'page', 1));
        $query = Product::query()
            ->with('media')
            ->where('active', true);

        if ($categorySlug = Arr::get($params, 'category')) {
            $category = Category::findBySlug($categorySlug);
            $categoryIds = $category
                ? $category->descendantsQuery(null, true)->pluck('id')
                : collect();

            $query->whereHas('categories', fn ($categories) => $categories->whereIn('categories.id', $categoryIds));
        }

        if ($search = Arr::get($params, 'search')) {
            $like = '%'.$search.'%';
            $textType = in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true) ? 'CHAR' : 'TEXT';

            $query->where(function ($products) use ($like, $textType) {
                $products->whereRaw("CAST(name AS {$textType}) LIKE ?", [$like])
                    ->orWhereRaw("CAST(description AS {$textType}) LIKE ?", [$like]);
            });
        }

        $priceStats = (clone $query)->selectRaw(
            'MIN(COALESCE(sale_price, price)) as min_price, MAX(COALESCE(sale_price, price)) as max_price'
        )->first();
        $this->prices = [
            'min_price' => ($priceStats->min_price ?? 0) / 100,
            'max_price' => ($priceStats->max_price ?? 0) / 100,
        ];
        $this->filters = collect();

        $priceRange = Arr::get($params, 'price');
        if (is_string($priceRange)) {
            $bounds = explode('_', $priceRange);
            if (count($bounds) === 2 && is_numeric($bounds[0]) && is_numeric($bounds[1])) {
                $query->whereRaw(
                    'COALESCE(sale_price, price) BETWEEN ? AND ?',
                    [(float) $bounds[0] * 100, (float) $bounds[1] * 100]
                );
            }
        }

        $sort = Arr::get($params, 'sort');
        if (is_string($sort)) {
            [$field, $direction] = array_pad(explode('_', $sort, 2), 2, null);
            if (in_array($field, ['popularity', 'novelty', 'price', 'rating'], true)
                && in_array($direction, ['asc', 'desc'], true)) {
                $query->orderBy(
                    $field === 'price' ? DB::raw('COALESCE(sale_price, price)') : 'created_at',
                    $direction
                );
            }
        }

        return $query->orderBy('id')
            ->paginate($perPage, ['*'], 'page', $page)
            ->appends($params);
    }

    public function getFilters(): Collection
    {
        return $this->filters ?? collect();
    }

    public function getPrices(): array
    {
        return $this->prices;
    }
}
