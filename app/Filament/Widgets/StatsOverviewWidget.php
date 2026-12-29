<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Các thẻ thống kê tổng quan trên bảng điều khiển quản trị. */
class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Đơn chờ xác nhận', Order::query()->where('status', Order::STATUS_PENDING)->count())
                ->description('Đơn cần được xử lý')
                ->color('warning'),
            Stat::make('Doanh thu tháng này', number_format((float) Order::query()
                ->whereIn('status', [Order::STATUS_CONFIRMED, Order::STATUS_COMPLETED])
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('total'), 0, ',', '.').' ₫')
                ->description('Đơn đã xác nhận hoặc hoàn thành')
                ->color('success'),
            Stat::make('Sắp hết hàng', Product::query()->where('active', true)->where('quantity', '<=', 10)->count())
                ->description('Sản phẩm còn tối đa 10 đơn vị')
                ->color('danger'),
            Stat::make('Khách hàng', Customer::query()->count())
                ->description('Khách đã đặt hàng')
                ->color('info'),
        ];
    }
}
