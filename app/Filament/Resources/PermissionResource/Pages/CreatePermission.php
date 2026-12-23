<?php

namespace App\Filament\Resources\PermissionResource\Pages;

use App\Filament\Resources\PermissionResource;
use Filament\Resources\Pages\CreateRecord;

/** Trang khai báo quyền mới cho hệ thống phân quyền. */
class CreatePermission extends CreateRecord
{
    protected static string $resource = PermissionResource::class;
}
