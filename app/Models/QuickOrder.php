<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** Đơn yêu cầu giao nước đá được gửi từ biểu mẫu đặt hàng nhanh. */
class QuickOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'address',
        'ice_type',
        'quantity',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];
}
