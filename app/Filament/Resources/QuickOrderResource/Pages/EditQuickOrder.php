<?php

namespace App\Filament\Resources\QuickOrderResource\Pages;

use App\Filament\Resources\QuickOrderResource;
use Filament\Resources\Pages\EditRecord;

/** Trang cập nhật trạng thái xử lý yêu cầu đặt hàng nhanh. */
class EditQuickOrder extends EditRecord
{
    protected static string $resource = QuickOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
