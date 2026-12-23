<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\CreateRecord;

/** Trang tạo tài khoản khách hàng từ khu vực quản trị. */
class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

}
