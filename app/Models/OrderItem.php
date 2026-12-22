<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_variant_id',
        'product_name',
        'sku',
        'variant_name',
        'variant_measure_value',
        'variant_measure_unit',
        'unit_price',
        'quantity',
        'line_total',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'variant_measure_value' => 'decimal:3',
            'quantity' => 'integer',
            'line_total' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function getVariantSpecificationAttribute(): ?string
    {
        if ($this->variant_name === null) {
            return null;
        }

        if ($this->variant_measure_value === null) {
            return $this->variant_name;
        }

        $value = rtrim(rtrim(number_format((float) $this->variant_measure_value, 3, '.', ''), '0'), '.');

        return trim($this->variant_name.' '.$value.' '.($this->variant_measure_unit ?? ''));
    }
}
