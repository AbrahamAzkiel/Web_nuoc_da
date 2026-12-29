<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

/** Tạo các quyền và vai trò được dùng để kiểm soát truy cập quản trị. */
class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        foreach (['admin'] as $name) {
            Role::firstOrCreate([
                'name' => $name,
                'guard_name' => 'web',
            ]);
        }
    }
}
