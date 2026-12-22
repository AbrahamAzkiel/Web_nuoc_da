<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'measure_value',
        'measure_unit',
        'price',
        'sale_price',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'measure_value' => 'decimal:3',
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getMeasurementLabelAttribute(): string
    {
        if ($this->measure_value === null) {
            return $this->name;
        }

        $value = rtrim(rtrim(number_format((float) $this->measure_value, 3, '.', ''), '0'), '.');

        return trim($this->name.' '.$value.' '.($this->measure_unit ?? ''));
    }
}
