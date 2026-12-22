<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms\Components\Select;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationGroup = 'Sales';

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make('Customer')
                ->schema([
                    Infolists\Components\TextEntry::make('customer_name'),
                    Infolists\Components\TextEntry::make('customer_email'),
                    Infolists\Components\TextEntry::make('phone'),
                    Infolists\Components\TextEntry::make('address')
                        ->label('Delivery address')
                        ->columnSpanFull(),
                    Infolists\Components\TextEntry::make('delivery_area')
                        ->placeholder('—'),
                    Infolists\Components\TextEntry::make('notes')
                        ->placeholder('—')
                        ->columnSpanFull(),
                    Infolists\Components\TextEntry::make('status')
                        ->formatStateUsing(fn (string $state, Order $record): string => $record->statusLabel())
                        ->badge(),
                    Infolists\Components\TextEntry::make('order_code')
                        ->label('Order number'),
                    Infolists\Components\TextEntry::make('total')
                        ->money('VND'),
                    Infolists\Components\TextEntry::make('created_at')
                        ->dateTime(),
                ])
                ->columns(2),
            Infolists\Components\Section::make('Items')
                ->schema([
                    Infolists\Components\RepeatableEntry::make('items')
                        ->schema([
                            Infolists\Components\TextEntry::make('product_name'),
                            Infolists\Components\TextEntry::make('variant_specification')
                                ->label('Specification')
                                ->placeholder('—'),
                            Infolists\Components\TextEntry::make('sku')
                                ->placeholder('—'),
                            Infolists\Components\TextEntry::make('unit_price')
                                ->money('VND'),
                            Infolists\Components\TextEntry::make('quantity'),
                            Infolists\Components\TextEntry::make('line_total')
                                ->money('VND'),
                        ])
                        ->columns(6),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->formatStateUsing(fn (int $state, Order $record): string => $record->order_code)
                    ->sortable(),
                Tables\Columns\TextColumn::make('customer_name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('customer_email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state, Order $record): string => $record->statusLabel())
                    ->sortable(),
                Tables\Columns\TextColumn::make('total')
                    ->money('VND')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('updateStatus')
                    ->label('Cập nhật trạng thái')
                    ->form([
                        Select::make('status')
                            ->label('Trạng thái mới')
                            ->options(fn (Order $record): array => $record->availableStatusTransitions())
                            ->rules(fn (Order $record): array => [
                                Rule::in(array_keys($record->availableStatusTransitions())),
                            ])
                            ->required(),
                    ])
                    ->action(fn (Order $record, array $data) => $record->transitionTo($data['status']))
                    ->visible(fn (Order $record): bool => $record->availableStatusTransitions() !== [])
                    ->successNotificationTitle('Đã cập nhật trạng thái đơn hàng'),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'view' => Pages\ViewOrder::route('/{record}'),
        ];
    }
}
