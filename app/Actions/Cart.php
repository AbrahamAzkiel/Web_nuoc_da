<?php

namespace App\Actions;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Repositories\CartRepository;
use App\Support\PriceCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Validation\ValidationException;
use JsonException;

class Cart
{
    public function __construct(
        private readonly CartRepository $repository,
        private readonly PriceCalculator $prices,
    ) {}

    public function add(Request $request, Product $product, ProductVariant $variant, int $quantity): array
    {
        $this->ensureAvailable($product, $variant);

        $items = $this->repository->readItems($request);
        $key = $this->key($product, $variant);
        $newQuantity = ($items[$key]['quantity'] ?? 0) + $quantity;

        if ($newQuantity > 99) {
            throw ValidationException::withMessages(['quantity' => 'A cart item cannot exceed 99 units.']);
        }

        $items[$key] = [
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'quantity' => $newQuantity,
            'price_snapshot' => $this->prices->effectivePrice($variant),
        ];

        return $this->store($items);
    }

    public function setQuantity(Request $request, Product $product, ProductVariant $variant, int $quantity): array
    {
        $items = $this->repository->readItems($request);
        $key = $this->key($product, $variant);

        if ($quantity === 0) {
            unset($items[$key]);

            return $this->store($items);
        }

        $this->ensureAvailable($product, $variant);

        if (! isset($items[$key])) {
            throw ValidationException::withMessages(['cart' => 'Không tìm thấy quy cách trong giỏ hàng.']);
        }

        $items[$key]['quantity'] = $quantity;

        return $this->store($items);
    }

    public function remove(Request $request, int $productId, int $variantId): array
    {
        $items = $this->repository->readItems($request);
        unset($items[$this->keyFromIds($productId, $variantId)]);

        return $this->store($items);
    }

    public function clear(): void
    {
        Cookie::queue('cart', '', -1);
    }

    private function ensureAvailable(Product $product, ProductVariant $variant): void
    {
        if (! $product->canAcceptOrders() || $variant->product_id !== $product->id || ! $variant->is_active) {
            throw ValidationException::withMessages(['product' => 'Sản phẩm hoặc quy cách hiện không nhận đặt hàng.']);
        }

        if ($this->prices->effectivePrice($variant) === null) {
            throw ValidationException::withMessages(['product' => 'Quy cách này cần được cửa hàng báo giá trước khi đặt hàng.']);
        }
    }

    private function key(Product $product, ProductVariant $variant): string
    {
        return $this->keyFromIds($product->id, $variant->id);
    }

    private function keyFromIds(int $productId, int $variantId): string
    {
        return $productId.':'.$variantId;
    }

    private function store(array $items): array
    {
        try {
            Cookie::queue('cart', json_encode($items, JSON_THROW_ON_ERROR), 43200);
        } catch (JsonException $exception) {
            throw new \RuntimeException('Unable to encode the cart cookie.', previous: $exception);
        }

        return $items;
    }
}
