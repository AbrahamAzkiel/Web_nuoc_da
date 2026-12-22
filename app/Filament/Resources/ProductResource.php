<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers\ProductVariantsRelationManager;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationGroup = 'Catalog';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('slug')
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true),
            Forms\Components\TextInput::make('sku')
                ->nullable()
                ->maxLength(100)
                ->unique(ignoreRecord: true),
            Forms\Components\Textarea::make('summary')
                ->rows(2),
            Forms\Components\Textarea::make('description')
                ->required()
                ->rows(5),
            FileUpload::make('image_path')
                ->image()
                ->maxSize(5120)
                ->disk('public')
                ->directory('products'),
            Forms\Components\Select::make('categories')
                ->multiple()
                ->relationship('categories', 'name')
                ->searchable()
                ->preload(),
            Forms\Components\Select::make('brand_id')
                ->relationship('brand', 'name')
                ->searchable()
                ->preload()
                ->nullable(),
            Forms\Components\Select::make('availability_status')
                ->options(Product::AVAILABILITY_STATUSES)
                ->required()
                ->default('available'),
            Forms\Components\Toggle::make('is_active')
                ->default(true),
            Forms\Components\Toggle::make('is_featured')
                ->default(false),
            Forms\Components\TextInput::make('sort_order')
                ->integer()
                ->minValue(0)
                ->maxValue(4294967295)
                ->default(0)
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sku')
                    ->searchable(),
                Tables\Columns\TextColumn::make('brand.name')
                    ->placeholder('—')
                    ->sortable(),
                ImageColumn::make('image_path')
                    ->getStateUsing(fn (Product $record): ?string => $record->image_url),
                Tables\Columns\TextColumn::make('availability_status')
                    ->formatStateUsing(fn (string $state): string => Product::AVAILABILITY_STATUSES[$state] ?? 'Chưa xác định')
                    ->badge(),
                Tables\Columns\TextColumn::make('variants_count')
                    ->counts('variants')
                    ->label('Quy cách'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn (Product $record): bool => ! $record->orderItems()->exists()
                        && ! $record->variants()->whereHas('orderItems')->exists()),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }

    public static function getRelations(): array
    {
        return [
            ProductVariantsRelationManager::class,
        ];
    }
}
