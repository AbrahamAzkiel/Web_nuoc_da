<?php

namespace App\Filament\Resources\BrandResource\Pages;

use App\Filament\Resources\BrandResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

/** Trang tạo thương hiệu mới cho sản phẩm. */
class CreateBrand extends CreateRecord
{
    protected static string $resource = BrandResource::class;
}
