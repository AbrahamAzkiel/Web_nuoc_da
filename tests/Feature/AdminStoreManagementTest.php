<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Role;
use App\Models\ShopSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminStoreManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_store_orders_customers_and_homepage_settings(): void
    {
        $role = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole($role);

        $customer = Customer::create([
            'name' => 'Nguyễn An',
            'phone' => '0900000000',
            'address' => 'Quận 1',
        ]);
        $order = $customer->orders()->create([
            'source' => 'cart',
            'status' => Order::STATUS_PENDING,
            'delivery_address' => 'Quận 1',
            'total' => 30000,
        ]);
        $order->items()->create([
            'product_name' => 'Đá viên túi 2 kg',
            'quantity' => 2,
            'unit_price' => 15000,
            'line_total' => 30000,
        ]);
        ShopSetting::current();

        $this->actingAs($admin)
            ->get('/admin/orders')
            ->assertOk()
            ->assertSee('Nguyễn An');

        $this->get('/admin/categories')
            ->assertOk()
            ->assertSee('Danh mục');

        $this->get('/admin/orders/' . $order->id)
            ->assertOk()
            ->assertSee('Đá viên túi 2 kg');

        $this->get('/admin/customers')
            ->assertOk()
            ->assertSee('Nguyễn An');

        $this->get('/admin/shop-settings')
            ->assertOk()
            ->assertSee('Nội dung trang chủ');
    }
}
