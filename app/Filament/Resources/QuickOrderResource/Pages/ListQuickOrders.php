<?php

namespace App\Filament\Resources\QuickOrderResource\Pages;

use App\Filament\Resources\QuickOrderResource;
use Filament\Resources\Pages\ListRecords;

/** Trang danh sách yêu cầu đặt hàng nhanh. */
class ListQuickOrders extends ListRecords
{
    protected static string $resource = QuickOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
