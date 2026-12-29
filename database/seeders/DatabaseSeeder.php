<?php

namespace Database\Seeders;

use App\Models\ShopSetting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Tạo quyền/tài khoản mẫu và catalog nước đá.
        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            IceShopCatalogSeeder::class,
        ]);

        ShopSetting::current();
    }
}
