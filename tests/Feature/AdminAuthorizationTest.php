<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\QuickOrder;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_writer_can_edit_catalog_but_cannot_delete_it(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $writer = User::factory()->create();
        $writer->assignRole(Role::findByName('writer'));

        $this->assertTrue($writer->canAccessAdminPanel());
        $this->assertTrue($writer->can('update', new Product()));
        $this->assertFalse($writer->can('deleteAny', Product::class));
        $this->assertFalse($writer->can('viewAny', QuickOrder::class));
    }

    public function test_admin_has_full_resource_access_but_regular_users_are_denied(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create();
        $admin->assignRole(Role::findByName('admin'));

        $regularUser = User::factory()->create();

        $this->assertTrue($admin->canAccessAdminPanel());
        $this->assertTrue($admin->can('deleteAny', Product::class));
        $this->assertTrue($admin->can('update', new QuickOrder()));
        $this->assertFalse($regularUser->canAccessAdminPanel());
    }
}
