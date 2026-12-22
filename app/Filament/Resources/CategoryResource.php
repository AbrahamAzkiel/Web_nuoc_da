<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Closure;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationGroup = 'Catalog';

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('slug')
                ->required()
                ->maxLength(70)
                ->unique(ignoreRecord: true),
            Forms\Components\Select::make('parent_id')
                ->relationship('parent', 'name')
                ->searchable()
                ->nullable()
                ->rules(fn (?Category $record): array => [
                    function (string $attribute, mixed $value, Closure $fail) use ($record): void {
                        if (! $record || ! $value) {
                            return;
                        }

                        $parentId = (int) $value;
                        $visited = [];

                        while ($parentId !== 0) {
                            if (isset($visited[$parentId])) {
                                $fail('The selected category already belongs to a circular hierarchy.');

                                return;
                            }

                            $visited[$parentId] = true;

                            if ($parentId === $record->id) {
                                $fail('A category cannot be its own parent or a descendant of itself.');

                                return;
                            }

                            $parentId = (int) Category::query()
                                ->whereKey($parentId)
                                ->value('parent_id');
                        }
                    },
                ]),
            FileUpload::make('image_path')
                ->image()
                ->maxSize(5120)
                ->disk('public')
                ->directory('categories'),
            Forms\Components\TextInput::make('sort_order')
                ->integer()
                ->minValue(0)
                ->maxValue(4294967295)
                ->default(1)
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
                Tables\Columns\TextColumn::make('slug')
                    ->searchable(),
                Tables\Columns\TextColumn::make('parent.name')
                    ->placeholder('—'),
                ImageColumn::make('image_path')
                    ->disk('public'),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
