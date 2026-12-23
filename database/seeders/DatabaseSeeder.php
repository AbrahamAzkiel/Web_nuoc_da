<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Tạo quyền/tài khoản mẫu và catalog nước đá; seeder sản phẩm thể thao cũ không được gọi tại đây.
        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            IceShopCatalogSeeder::class,
        ]);
    }
}
