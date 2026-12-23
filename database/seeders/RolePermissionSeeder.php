<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

/** Tạo các quyền và vai trò được dùng để kiểm soát truy cập quản trị. */
class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $roles = collect(['super admin', 'admin', 'writer', 'manager'])
            ->mapWithKeys(fn (string $name) => [
                $name => Role::firstOrCreate([
                    'name' => $name,
                    'guard_name' => 'web',
                ]),
            ]);
        $actions = ['create', 'edit', 'delete', 'view', 'view any'];

        $modelFiles = scandir(app_path('Models'));

        foreach ($modelFiles as $modelFile) {
            if (!is_file(app_path('Models/' . $modelFile))) {
                continue;
            }
            $modelName = str(pathinfo($modelFile, PATHINFO_FILENAME))
                ->pluralStudly()
                ->kebab()
                ->replace('-', ' ');
            foreach ($actions as $action) {
                $permissionName = $action . ' ' . $modelName;
                Permission::firstOrCreate([
                    'name' => $permissionName,
                    'guard_name' => 'web',
                ]);
            }
        }

        $allPermissions = Permission::query()->where('guard_name', 'web')->get();
        $roles['super admin']->syncPermissions($allPermissions);
        $roles['admin']->syncPermissions($allPermissions);

        $this->syncRolePermissions($roles['manager'], [
            'products', 'categories', 'brands', 'attributes', 'labels', 'sliders', 'quick orders',
        ], ['view', 'view any', 'create', 'edit']);

        $this->syncRolePermissions($roles['writer'], [
            'products', 'categories', 'brands', 'labels', 'sliders',
        ], ['view', 'view any', 'create', 'edit']);
    }

    /**
     * @param  list<string>  $resources
     * @param  list<string>  $actions
     */
    private function syncRolePermissions(Role $role, array $resources, array $actions): void
    {
        $permissions = collect($resources)
            ->crossJoin($actions)
            ->map(fn (array $permission) => $permission[1] . ' ' . $permission[0])
            ->all();

        $role->syncPermissions($permissions);
    }
}
