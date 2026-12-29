<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isLocal()) {
            return;
        }

        $password = env('ICE_SHOP_ADMIN_PASSWORD');
        if (! $password) {
            throw new RuntimeException('Set ICE_SHOP_ADMIN_PASSWORD before seeding the local admin account.');
        }

        $admin = User::query()->firstOrCreate(
            ['email' => env('ICE_SHOP_ADMIN_EMAIL', 'admin@ice-shop.test')],
            [
                'name' => 'Quản trị cửa hàng',
                'password' => Hash::make($password),
            ]
        );

        $admin->syncRoles(['admin']);
    }
}
