<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Vận hành cửa hàng';

    protected static ?string $navigationLabel = 'Đơn hàng';

    protected static ?string $modelLabel = 'đơn hàng';

    protected static ?string $pluralModelLabel = 'đơn hàng';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('status')
                ->label('Trạng thái')
                ->options([
                    Order::STATUS_PENDING => 'Chờ xác nhận',
                    Order::STATUS_CONFIRMED => 'Đã xác nhận',
                    Order::STATUS_COMPLETED => 'Hoàn thành',
                    Order::STATUS_CANCELLED => 'Đã hủy',
                ])
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('Mã đơn')->formatStateUsing(fn ($state): string => '#'.$state)->sortable(),
                Tables\Columns\TextColumn::make('customer.name')->label('Khách hàng')->searchable(),
                Tables\Columns\TextColumn::make('customer.phone')->label('Số điện thoại')->searchable(),
                Tables\Columns\TextColumn::make('source')->label('Nguồn')->formatStateUsing(fn (string $state): string => $state === 'quick' ? 'Đặt nhanh' : 'Giỏ hàng'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Trạng thái')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Order::labelForStatus($state))
                    ->color(fn (string $state): string => match ($state) {
                        Order::STATUS_CONFIRMED => 'info',
                        Order::STATUS_COMPLETED => 'success',
                        Order::STATUS_CANCELLED => 'danger',
                        default => 'warning',
                    }),
                Tables\Columns\TextColumn::make('total')
                    ->label('Tổng tiền')
                    ->formatStateUsing(fn ($state): string => $state === null ? 'Cần xác nhận' : number_format((float) $state, 0, ',', '.').' ₫')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')->label('Ngày đặt')->dateTime()->sortable(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('Chi tiết'),
                Tables\Actions\EditAction::make()->label('Cập nhật trạng thái'),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'view' => Pages\ViewOrder::route('/{record}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
