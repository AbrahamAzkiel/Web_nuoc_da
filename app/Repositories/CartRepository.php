<?php

namespace App\Repositories;

use App\Models\ProductVariant;
use App\Support\PriceCalculator;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use JsonException;

class CartRepository
{
    public function __construct(private readonly PriceCalculator $prices) {}

    public function readItems(Request $request): array
    {
        $raw = $request->cookie('cart');

        if ($raw === null || $raw === '') {
            return [];
        }

        try {
            $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw ValidationException::withMessages(['cart' => 'The saved cart is invalid.']);
        }

        if (! is_array($decoded)) {
            throw ValidationException::withMessages(['cart' => 'The saved cart is invalid.']);
        }

        $items = [];

        foreach ($decoded as $key => $line) {
            if (is_int($key) || ctype_digit((string) $key)) {
                throw ValidationException::withMessages([
                    'cart' => 'Giỏ hàng cũ chưa có thông tin quy cách. Vui lòng thêm lại sản phẩm trước khi đặt hàng.',
                ]);
            }

            if (
                ! preg_match('/^([1-9]\d*):([1-9]\d*)$/', (string) $key, $matches)
                || ! is_array($line)
                || ! isset($line['product_id'], $line['variant_id'], $line['quantity'])
            ) {
                throw ValidationException::withMessages(['cart' => 'Giỏ hàng đã lưu có thông tin không hợp lệ. Vui lòng kiểm tra lại.']);
            }

            $keyProductId = filter_var($matches[1], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $keyVariantId = filter_var($matches[2], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $productId = filter_var($line['product_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $variantId = filter_var($line['variant_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

            if (
                $keyProductId === false
                || $keyVariantId === false
                || $productId !== $keyProductId
                || $variantId !== $keyVariantId
                || ! is_int($line['quantity'])
                || $line['quantity'] < 1
                || $line['quantity'] > 99
                || ! $this->validPriceSnapshot($line['price_snapshot'] ?? null)
            ) {
                throw ValidationException::withMessages(['cart' => 'Giỏ hàng đã lưu có thông tin không hợp lệ. Vui lòng kiểm tra lại.']);
            }

            $items[(string) $key] = [
                'product_id' => $productId,
                'variant_id' => $variantId,
                'quantity' => $line['quantity'],
                'price_snapshot' => $line['price_snapshot'] ?? null,
            ];
        }

        return $items;
    }

    public function summary(Request $request): array
    {
        return $this->summaryFor($this->readItems($request));
    }

    public function summaryFor(array $items): array
    {
        $variants = ProductVariant::query()
            ->whereIn('id', array_column($items, 'variant_id'))
            ->with(['product.categories', 'product.brand'])
            ->get()
            ->keyBy('id');

        $cartItems = [];
        $cartCount = 0;
        $subtotalCents = 0;
        $pricingAvailable = true;
        $allItemsAvailable = true;
        $priceChanged = false;

        foreach ($items as $line) {
            $variant = $variants->get($line['variant_id']);
            $product = $variant?->product;
            $quantity = $line['quantity'];
            $unitPrice = $variant === null ? null : $this->prices->effectivePrice($variant);
            $available = $product !== null
                && $variant->product_id === $line['product_id']
                && $product->canAcceptOrders()
                && $variant->is_active
                && $unitPrice !== null;
            $lineTotal = null;
            $linePriceChanged = $this->priceChanged($line['price_snapshot'], $unitPrice);

            if ($unitPrice !== null) {
                $lineCents = $this->prices->toMinorUnits($unitPrice) * $quantity;
                $lineTotal = $this->prices->fromMinorUnits($lineCents);
                $subtotalCents += $lineCents;
            } else {
                $pricingAvailable = false;
            }

            if (! $available) {
                $allItemsAvailable = false;
            }

            $priceChanged = $priceChanged || $linePriceChanged;
            $cartCount += $quantity;
            $cartItems[] = [
                'product_id' => $line['product_id'],
                'variant_id' => $line['variant_id'],
                'quantity' => $quantity,
                'product' => $product,
                'variant' => $variant,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
                'available' => $available,
                'price_changed' => $linePriceChanged,
            ];
        }

        return [
            'items' => $cartItems,
            'count' => $cartCount,
            'subtotal' => $pricingAvailable && $allItemsAvailable
                ? $this->prices->fromMinorUnits($subtotalCents)
                : null,
            'pricing_available' => $pricingAvailable,
            'all_items_available' => $allItemsAvailable,
            'price_changed' => $priceChanged,
        ];
    }

    private function validPriceSnapshot(mixed $price): bool
    {
        return $price === null
            || (is_string($price) && preg_match('/^\d{1,10}(?:\.\d{1,2})?$/', $price) === 1);
    }

    private function priceChanged(?string $snapshot, ?string $current): bool
    {
        if ($snapshot === null || $current === null) {
            return $snapshot !== $current;
        }

        return $this->prices->toMinorUnits($snapshot) !== $this->prices->toMinorUnits($current);
    }
}
