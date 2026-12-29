<?php

namespace App\Filament\Resources\RoleResource\Pages;

use App\Filament\Resources\RoleResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

/** Trang tạo vai trò tài khoản mới. */
class CreateRole extends CreateRecord
{
    protected static string $resource = RoleResource::class;
}
