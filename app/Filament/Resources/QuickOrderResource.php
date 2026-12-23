<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuickOrderResource\Pages;
use App\Models\QuickOrder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

/** Danh sách yêu cầu đặt hàng nhanh và cập nhật trạng thái xử lý. */
class QuickOrderResource extends Resource
{
    protected static ?string $model = QuickOrder::class;

    protected static ?string $navigationGroup = 'Administration';

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationLabel = 'Quick orders';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('status')
                ->required()
                ->maxLength(30),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('phone'),
                Tables\Columns\TextColumn::make('address')->wrap(),
                Tables\Columns\TextColumn::make('ice_type'),
                Tables\Columns\TextColumn::make('quantity'),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuickOrders::route('/'),
            'edit' => Pages\EditQuickOrder::route('/{record}/edit'),
        ];
    }
}
