<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Actions;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('Thông tin khách hàng')->schema([
                TextEntry::make('customer.name')->label('Họ tên'),
                TextEntry::make('customer.phone')->label('Số điện thoại'),
                TextEntry::make('delivery_address')->label('Địa chỉ giao hàng'),
                TextEntry::make('status')->label('Trạng thái'),
            ])->columns(2),
            Section::make('Sản phẩm')->schema([
                RepeatableEntry::make('items')->schema([
                    TextEntry::make('product_name')->label('Sản phẩm'),
                    TextEntry::make('quantity')->label('Số lượng'),
                    TextEntry::make('unit_price')
                        ->label('Đơn giá')
                        ->formatStateUsing(fn ($state): string => $state === null ? 'Cần xác nhận' : number_format((float) $state, 0, ',', '.').' ₫'),
                ])->columns(3),
                TextEntry::make('total')
                    ->label('Tổng tiền')
                    ->formatStateUsing(fn ($state): string => $state === null ? 'Cần xác nhận' : number_format((float) $state, 0, ',', '.').' ₫'),
            ]),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [Actions\EditAction::make()->label('Cập nhật trạng thái')];
    }
}
