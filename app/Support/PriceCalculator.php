<?php

namespace App\Support;

use App\Models\ProductVariant;
use InvalidArgumentException;

class PriceCalculator
{
    public function effectivePrice(ProductVariant $variant): ?string
    {
        if ($variant->sale_price === null) {
            return $variant->price;
        }

        if (
            $variant->price === null
            || $this->toMinorUnits($variant->sale_price) > $this->toMinorUnits($variant->price)
        ) {
            return null;
        }

        return $variant->sale_price;
    }

    public function toMinorUnits(string $amount): int
    {
        if (! preg_match('/^\d+(?:\.\d{1,2})?$/', $amount)) {
            throw new InvalidArgumentException('Prices must be non-negative decimal amounts with at most two decimal places.');
        }

        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '0');

        return ((int) $whole * 100) + (int) str_pad($fraction, 2, '0');
    }

    public function fromMinorUnits(int $amount): string
    {
        return number_format($amount / 100, 2, '.', '');
    }
}
