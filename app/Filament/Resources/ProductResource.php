<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use CodeWithDennis\FilamentSelectTree\SelectTree;
use Filament\Forms;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\CheckboxColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** Cấu hình biểu mẫu, bảng và hành động quản trị sản phẩm trong Filament. */
class ProductResource extends Resource
{
    use Translatable;

    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Vận hành cửa hàng';

    protected static ?string $navigationLabel = 'Sản phẩm';

    protected static ?string $modelLabel = 'sản phẩm';

    protected static ?string $pluralModelLabel = 'sản phẩm';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'products';

    public static function form(Form $form): Form
    {
        return $form->schema([
            SelectTree::make('categories')
                ->label('Danh mục')
                ->relationship('categories', 'name', 'parent_id'),
            TextInput::make('name')
                ->label('Tên sản phẩm')
                ->required(),
            TextInput::make('sku')
                ->label('Mã SKU')
                ->disabled()
                ->dehydrated(false),
            TextInput::make('slug')
                ->label('Đường dẫn')
                ->disabled()
                ->dehydrated(false),
            Textarea::make('description')
                ->label('Mô tả')
                ->rows(4),
            TextInput::make('quantity')
                ->label('Số lượng tồn kho')
                ->required()
                ->integer(),
            TextInput::make('price')
                ->label('Giá bán')
                ->required()
                ->numeric(),
            TextInput::make('sale_price')
                ->label('Giá khuyến mãi')
                ->nullable()
                ->numeric(),
            Checkbox::make('active')->label('Đang hiển thị'),
            Placeholder::make('created_at')
                ->label('Ngày tạo')
                ->content(fn (?Product $record): string => $record?->created_at?->diffForHumans() ?? '-'),
            Placeholder::make('updated_at')
                ->label('Cập nhật lần cuối')
                ->content(fn (?Product $record): string => $record?->updated_at?->diffForHumans() ?? '-'),
            SpatieMediaLibraryFileUpload::make('media')
                ->label('Ảnh sản phẩm')
                ->multiple()
                ->reorderable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('media'))
            ->columns([
                TextColumn::make('sku')->label('Mã hàng'),
                TextColumn::make('name')
                    ->label('Tên sản phẩm')
                    ->searchable()
                    ->wrap()
                    ->sortable(),
                TextColumn::make('quantity')->label('Tồn kho'),
                ImageColumn::make('first_img_url')
                    ->label('Ảnh sản phẩm'),
                TextColumn::make('price')->label('Giá')->suffix(' ₫'),
                TextColumn::make('sale_price')->label('Giá khuyến mãi')->suffix(' ₫'),
                CheckboxColumn::make('active')->label('Đang hiển thị'),
                TextColumn::make('created_at')
                    ->label('Ngày tạo')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Cập nhật lần cuối')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                Action::make('site-view')
                    ->label('Xem trên trang bán hàng')
                    ->icon('heroicon-s-arrow-up-right')
                    ->color('success')
                    ->url(fn (Action $action): string => route('product', ['slug' => $action->getRecord()->slug]), true),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->filters([
                SelectFilter::make('categories')
                    ->label('Danh mục')
                    ->relationship('categories', 'name'),
                Filter::make('created_at')
                    ->label('Ngày tạo')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')->label('Từ ngày'),
                        Forms\Components\DatePicker::make('created_until')->label('Đến ngày'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
                Filter::make('sale_price')
                    ->label('Giá khuyến mãi')
                    ->form([
                        TextInput::make('sale_price_from')->label('Từ giá')->numeric(),
                        TextInput::make('sale_price_to')->label('Đến giá')->numeric(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['sale_price_from'],
                                fn (Builder $query, $price): Builder => $query->where('sale_price', '>=', $price * 100),
                            )
                            ->when(
                                $data['sale_price_to'],
                                fn (Builder $query, $price): Builder => $query->where('sale_price', '<=', $price * 100),
                            );
                    }),
                TernaryFilter::make('active')->label('Đang hiển thị'),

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

    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery();
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'slug', 'sku'];
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return [];
    }
}
