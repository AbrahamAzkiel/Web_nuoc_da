<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Resources\Pages\CreateRecord;

/** Trang tạo sản phẩm và nhập giá, tồn kho, ảnh, danh mục/thuộc tính. */
class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function getActions(): array
    {
        return [

        ];
    }
}
