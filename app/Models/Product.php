<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    public const AVAILABILITY_STATUSES = [
        'available' => 'Sẵn hàng (Sản xuất 24/7)',
        'paused' => 'Tạm ngừng nhận đơn',
    ];

    protected $fillable = [
        'name',
        'slug',
        'summary',
        'description',
        'image_path',
        'brand_id',
        'sku',
        'quantity',
        'price',
        'sale_price',
        'availability_status',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'quantity' => 'integer',
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
        ];
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'product_category')
            ->withTimestamps();
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sort_order')->orderBy('id');
    }

    public function canAcceptOrders(): bool
    {
        return $this->is_active && $this->availability_status === 'available';
    }

    public function availabilityLabel(): string
    {
        return self::AVAILABILITY_STATUSES[$this->availability_status] ?? 'Chưa xác định';
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (Str::startsWith($this->image_path, ['http://', 'https://'])) {
            return $this->image_path;
        }

        if (Storage::disk('public')->exists($this->image_path)) {
            return Storage::disk('public')->url($this->image_path);
        }

        return asset($this->image_path);
    }
}
