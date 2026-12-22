<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Order extends Model
{
    public const STATUS_LABELS = [
        'pending' => 'Mới tiếp nhận',
        'confirmed' => 'Đã liên hệ/xác nhận',
        'preparing' => 'Đang chuẩn bị giao',
        'delivered' => 'Đã giao',
        'cancelled' => 'Đã hủy',
    ];

    private const STATUS_TRANSITIONS = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['preparing', 'cancelled'],
        'preparing' => ['delivered', 'cancelled'],
        'delivered' => [],
        'cancelled' => [],
    ];

    protected $appends = ['order_code'];

    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_email',
        'phone',
        'address',
        'delivery_area',
        'notes',
        'checkout_token',
        'status',
        'total',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getOrderCodeAttribute(): string
    {
        return 'DS-'.str_pad((string) $this->getKey(), 8, '0', STR_PAD_LEFT);
    }

    public function availableStatusTransitions(): array
    {
        $nextStatuses = self::STATUS_TRANSITIONS[$this->status] ?? [];

        return array_intersect_key(self::STATUS_LABELS, array_fill_keys($nextStatuses, true));
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function transitionTo(string $status): void
    {
        DB::transaction(function () use ($status): void {
            $order = self::query()->lockForUpdate()->findOrFail($this->getKey());

            if (! array_key_exists($status, $order->availableStatusTransitions())) {
                throw ValidationException::withMessages([
                    'status' => 'Trạng thái đơn hàng không thể chuyển theo quy trình hiện tại.',
                ]);
            }

            $order->forceFill(['status' => $status])->save();
            $this->setRawAttributes($order->getAttributes(), true);
        });
    }
}
