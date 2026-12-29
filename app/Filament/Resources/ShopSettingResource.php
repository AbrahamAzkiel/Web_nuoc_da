<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ShopSettingResource\Pages;
use App\Models\ShopSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ShopSettingResource extends Resource
{
    protected static ?string $model = ShopSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-home-modern';

    protected static ?string $navigationGroup = 'Vận hành cửa hàng';

    protected static ?string $navigationLabel = 'Nội dung trang chủ';

    protected static ?string $modelLabel = 'nội dung trang chủ';

    protected static ?string $pluralModelLabel = 'nội dung trang chủ';

    protected static ?int $navigationSort = 5;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        ShopSetting::current();

        return parent::getEloquentQuery();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Trang chủ')->schema([
                Forms\Components\TextInput::make('hero_label')->label('Nhãn giới thiệu')->maxLength(255),
                Forms\Components\TextInput::make('hero_title')->label('Tiêu đề chính')->maxLength(255),
                Forms\Components\Textarea::make('hero_description')->label('Mô tả chính')->rows(3),
                Forms\Components\TextInput::make('intro_title')->label('Tiêu đề giới thiệu')->maxLength(255),
                Forms\Components\Textarea::make('intro_description')->label('Nội dung giới thiệu')->rows(4),
            ])->columns(2),
            Forms\Components\Section::make('Liên hệ và giao hàng')->schema([
                Forms\Components\TextInput::make('phone')->label('Số điện thoại')->tel()->maxLength(50),
                Forms\Components\TextInput::make('zalo_url')->label('Liên kết Zalo')->url()->maxLength(255),
                Forms\Components\TextInput::make('address')->label('Địa chỉ')->maxLength(500),
                Forms\Components\Textarea::make('service_area')->label('Khu vực giao hàng')->rows(3),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('hero_title')->label('Tiêu đề trang chủ')->searchable(),
            Tables\Columns\TextColumn::make('phone')->label('Điện thoại'),
            Tables\Columns\TextColumn::make('updated_at')->label('Cập nhật')->dateTime()->sortable(),
        ])->actions([
            Tables\Actions\EditAction::make()->label('Chỉnh sửa nội dung'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListShopSettings::route('/'),
            'edit' => Pages\EditShopSetting::route('/{record}/edit'),
        ];
    }
}
