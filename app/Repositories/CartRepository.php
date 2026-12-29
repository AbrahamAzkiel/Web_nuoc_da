<?php

namespace App\Repositories;

use App\Actions\Cart;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Collection as BaseCollection;

/** Đọc cookie giỏ hàng và lấy các bản ghi sản phẩm cần hiển thị. */
class CartRepository
{
    private const COOKIE = 'cart';

    public function getItems(Request $request): array
    {
        return Cart::toList($this->read($request));
    }

    public function getCount(Request $request): int
    {
        return array_sum($this->read($request));
    }

    /** @return Collection<int, Product> */
    public function getProducts(Request $request): Collection
    {
        $items = $this->read($request);
        if (!$items) {
            return new Collection();
        }

        return Product::query()
            ->with('media')
            ->whereIn('id', array_keys($items))
            ->get();
    }

    /** @return BaseCollection<int, array{product: Product, quantity: int}> */
    public function getOrderItems(Request $request): BaseCollection
    {
        $quantities = collect($this->getItems($request))
            ->mapWithKeys(fn (array $item) => [$item['id'] => $item['quantity']]);

        return $this->getProducts($request)
            ->map(fn (Product $product) => [
                'product' => $product,
                'quantity' => (int) ($quantities->get($product->id) ?? 0),
            ])
            ->filter(fn (array $item) => $item['quantity'] > 0)
            ->values();
    }

    private function read(Request $request): array
    {
        $raw = $request->cookie(self::COOKIE);
        if (!$raw) {
            return [];
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }
}
