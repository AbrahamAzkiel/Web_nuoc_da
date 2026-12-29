<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

/** Quản lý địa chỉ giao hàng gắn với một tài khoản khách hàng. */
class AddressesRelationManager extends RelationManager
{
    protected static string $relationship = 'addresses';

    protected static ?string $title = 'Địa chỉ giao hàng';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('country_iso')
                    ->label('Mã quốc gia')
                    ->required()
                    ->maxLength(2),
                Forms\Components\TextInput::make('city')
                    ->label('Thành phố')
                    ->required()
                    ->maxLength(60),
                Forms\Components\TextInput::make('street')
                    ->label('Đường')
                    ->required()
                    ->maxLength(60),
                Forms\Components\TextInput::make('zip_code')
                    ->label('Mã bưu chính')
                    ->required()
                    ->maxLength(15),
                Forms\Components\TextInput::make('house_number')
                    ->label('Số nhà')
                    ->required()
                    ->maxLength(10),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('city')
            ->columns([
                Tables\Columns\TextColumn::make('country_iso')->label('Mã quốc gia'),
                Tables\Columns\TextColumn::make('city')->label('Thành phố')->wrap(),
                Tables\Columns\TextColumn::make('street')->label('Đường')->wrap(),
                Tables\Columns\TextColumn::make('house_number')->label('Số nhà'),
                Tables\Columns\TextColumn::make('zip_code')->label('Mã bưu chính'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
