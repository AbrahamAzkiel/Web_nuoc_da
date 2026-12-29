<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use CodeWithDennis\FilamentSelectTree\SelectTree;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;

/** Cấu hình CRUD danh mục, cây phân cấp và ảnh hiển thị danh mục. */
class CategoryResource extends Resource
{
    use Translatable;

    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Vận hành cửa hàng';

    protected static ?string $navigationLabel = 'Danh mục';

    protected static ?string $modelLabel = 'danh mục';

    protected static ?string $pluralModelLabel = 'danh mục';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                SelectTree::make('parent_id')
                    ->relationship(relationship: 'parent', titleAttribute: 'name', parentAttribute: 'parent_id')
                    ->label('Danh mục cha')
                    ->placeholder('Chọn danh mục cha')
                    ->saveRelationshipsUsing(function (Category $childNode, $state) {
                        if (! $state) {
                            return;
                        }
                        $parentNode = Category::find($state);
                        $childNode->appendTo($parentNode)->save();
                    })
                    ->enableBranchNode()
                    ->withCount()
                    ->searchable(),
                Forms\Components\TextInput::make('name')
                    ->label('Tên danh mục')
                    ->required(),
                Forms\Components\TextInput::make('slug')->hiddenOn('create')
                    ->label('Đường dẫn')
                    ->required()
                    ->maxLength(60),
                FileUpload::make('image')
                    ->label('Ảnh danh mục')
                    ->image()
                    ->directory('categories')
                    ->imageEditor(),
                Forms\Components\TextInput::make('order')->hiddenOn('create')
                    ->label('Thứ tự hiển thị')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Tên danh mục')
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
                    ->label('Đường dẫn')
                    ->searchable(),
                ImageColumn::make('image')
                    ->label('Ảnh')
                    ->defaultImageUrl(url('img/no-img-available.png')),
                Tables\Columns\TextColumn::make('order')
                    ->label('Thứ tự')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Ngày tạo')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Cập nhật lần cuối')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Action::make('site-view')
                    ->label('Xem trên trang bán hàng')
                    ->icon('heroicon-s-arrow-up-right')
                    ->color('success')
                    ->url(fn (Action $action): string => route('catalog', ['category' => $action->getRecord()->slug]), true),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])->defaultSort('id', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'view' => Pages\ViewCategory::route('/{record}'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
