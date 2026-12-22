<?php

namespace App\Filament\Resources\ProductResource\RelationManagers;

use App\Models\ProductVariant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class ProductVariantsRelationManager extends RelationManager
{
    protected static string $relationship = 'variants';

    protected static ?string $recordTitleAttribute = 'name';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->required()
                ->helperText('Nhập tên loại quy cách; khai báo trọng lượng và đơn vị ở các trường bên dưới nếu có.')
                ->maxLength(255)
                ->unique(
                    table: 'product_variants',
                    column: 'name',
                    ignoreRecord: true,
                    modifyRuleUsing: fn (Unique $rule): Unique => $rule->where('product_id', $this->getOwnerRecord()->getKey()),
                ),
            Forms\Components\TextInput::make('measure_value')
                ->numeric()
                ->minValue(0.001)
                ->maxValue('9999999.999')
                ->nullable(),
            Forms\Components\TextInput::make('measure_unit')
                ->maxLength(24)
                ->nullable(),
            Forms\Components\TextInput::make('price')
                ->numeric()
                ->minValue(0)
                ->maxValue('9999999999.99')
                ->nullable(),
            Forms\Components\TextInput::make('sale_price')
                ->numeric()
                ->minValue(0)
                ->maxValue('9999999999.99')
                ->lte('price')
                ->nullable(),
            Forms\Components\Toggle::make('is_active')
                ->default(false),
            Forms\Components\TextInput::make('sort_order')
                ->integer()
                ->minValue(0)
                ->maxValue(4294967295)
                ->default(0)
                ->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('measurement_label')
                    ->label('Quy cách')
                    ->searchable(['name', 'measure_unit']),
                Tables\Columns\TextColumn::make('price')
                    ->money('VND')
                    ->placeholder('Liên hệ báo giá'),
                Tables\Columns\TextColumn::make('sale_price')
                    ->money('VND')
                    ->placeholder('—'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Đang bán'),
                Tables\Columns\TextColumn::make('sort_order')
                    ->sortable(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn (ProductVariant $record): bool => ! $record->orderItems()->exists()),
            ])
            ->defaultSort('sort_order');
    }
}
