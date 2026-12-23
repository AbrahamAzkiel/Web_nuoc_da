<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $seeders = [
            RolePermissionSeeder::class,
            IceShopCatalogSeeder::class,
        ];

        if (app()->environment(['local', 'testing'])) {
            $seeders[] = UserSeeder::class;
        }

        // Tài khoản mẫu chỉ được tạo trong môi trường phát triển và kiểm thử.
        $this->call($seeders);
    }
}
