<?php

namespace Tests\Feature;

use App\Filament\Resources\BrandResource\Pages\CreateBrand;
use App\Filament\Resources\BrandResource\Pages\EditBrand;
use App\Filament\Resources\BrandResource\Pages\ListBrands;
use App\Filament\Resources\CategoryResource\Pages\CreateCategory;
use App\Filament\Resources\CategoryResource\Pages\EditCategory;
use App\Filament\Resources\CategoryResource\Pages\ListCategories;
use App\Filament\Resources\OrderResource\Pages\ListOrders;
use App\Filament\Resources\OrderResource\Pages\ViewOrder;
use App\Filament\Resources\ProductResource\Pages\CreateProduct;
use App\Filament\Resources\ProductResource\Pages\EditProduct;
use App\Filament\Resources\ProductResource\Pages\ListProducts;
use App\Filament\Resources\ProductResource\RelationManagers\ProductVariantsRelationManager;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_users_explicitly_granted_admin_access_can_open_the_panel(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin')->assertForbidden();

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_admin_access_is_granted_and_revoked_only_by_console_commands(): void
    {
        $user = User::factory()->create(['email' => 'admin@example.test']);

        $this->artisan('admin:grant', ['email' => $user->email])->assertExitCode(0);
        $this->assertTrue($user->fresh()->is_admin);

        $this->artisan('admin:revoke', ['email' => $user->email])->assertExitCode(0);
        $this->assertFalse($user->fresh()->is_admin);
    }

    public function test_product_admin_form_rejects_values_outside_database_limits(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name' => 'Sản phẩm kiểm tra',
                'slug' => 'san-pham-kiem-tra',
                'sku' => 'LIMIT-001',
                'summary' => null,
                'description' => 'Mô tả',
                'image_path' => null,
                'categories' => [],
                'brand_id' => null,
                'availability_status' => 'available',
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => -1,
            ])
            ->call('create')
            ->assertHasFormErrors(['sort_order']);

        $this->assertDatabaseMissing('products', ['slug' => 'san-pham-kiem-tra']);
    }

    public function test_variant_admin_form_accepts_exact_database_maximum_values(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $product = Product::query()->create([
            'name' => 'Sản phẩm giới hạn',
            'slug' => 'san-pham-gioi-han',
            'description' => 'Mô tả',
        ]);

        Livewire::test(ProductVariantsRelationManager::class, [
            'ownerRecord' => $product,
            'pageClass' => EditProduct::class,
        ])
            ->callTableAction('create', data: [
                'name' => 'Quy cách giá tối đa',
                'measure_value' => '9999999.999',
                'measure_unit' => 'kg',
                'price' => '9999999999.99',
                'sale_price' => null,
                'is_active' => true,
                'sort_order' => 4294967295,
            ])
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('product_variants', [
            'product_id' => $product->id,
            'price' => '9999999999.99',
            'sort_order' => 4294967295,
        ]);
    }

    public function test_variant_admin_form_rejects_sale_price_above_regular_price(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $product = Product::query()->create([
            'name' => 'Sản phẩm khuyến mãi',
            'slug' => 'san-pham-khuyen-mai',
            'description' => 'Mô tả',
        ]);

        Livewire::test(ProductVariantsRelationManager::class, [
            'ownerRecord' => $product,
            'pageClass' => EditProduct::class,
        ])
            ->callTableAction('create', data: [
                'name' => 'Quy cách khuyến mãi',
                'price' => '100.00',
                'sale_price' => '100.01',
                'is_active' => true,
                'sort_order' => 0,
            ])
            ->assertHasTableActionErrors(['sale_price']);

        $this->assertDatabaseMissing('product_variants', [
            'product_id' => $product->id,
            'name' => 'Quy cách khuyến mãi',
        ]);
    }

    public function test_variant_admin_form_rejects_negative_measurement_and_price(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $product = Product::query()->create([
            'name' => 'Sản phẩm âm',
            'slug' => 'san-pham-am',
            'description' => 'Mô tả',
        ]);

        Livewire::test(ProductVariantsRelationManager::class, [
            'ownerRecord' => $product,
            'pageClass' => EditProduct::class,
        ])
            ->callTableAction('create', data: [
                'name' => 'Quy cách âm',
                'measure_value' => -1,
                'price' => '-1.00',
                'sale_price' => null,
                'is_active' => true,
                'sort_order' => 0,
            ])
            ->assertHasTableActionErrors(['measure_value', 'price']);

        $this->assertDatabaseMissing('product_variants', [
            'product_id' => $product->id,
            'name' => 'Quy cách âm',
        ]);
    }

    public function test_admin_can_manage_variants_and_referenced_variants_cannot_be_deleted(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $product = Product::query()->create([
            'name' => 'Sản phẩm có quy cách',
            'slug' => 'san-pham-co-quy-cach',
            'description' => 'Mô tả',
        ]);
        $manager = Livewire::test(ProductVariantsRelationManager::class, [
            'ownerRecord' => $product,
            'pageClass' => EditProduct::class,
        ]);

        $manager->callTableAction('create', data: [
            'name' => 'Bao',
            'measure_value' => '20.000',
            'measure_unit' => 'kg',
            'price' => '25000.00',
            'sale_price' => '22000.00',
            'is_active' => false,
            'sort_order' => 3,
        ])->assertHasNoTableActionErrors();

        $variant = $product->variants()->firstOrFail();
        $manager->callTableAction('edit', $variant, data: [
            'is_active' => true,
            'sort_order' => 1,
        ])->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('product_variants', [
            'id' => $variant->id,
            'is_active' => true,
            'sort_order' => 1,
            'price' => '25000.00',
            'sale_price' => '22000.00',
        ]);

        $order = Order::query()->create([
            'customer_name' => 'Khách hàng',
            'customer_email' => 'customer@example.test',
            'phone' => '0900',
            'address' => 'Địa chỉ',
            'status' => 'pending',
            'total' => '22000.00',
        ]);
        OrderItem::query()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'product_name' => $product->name,
            'variant_name' => 'Bao',
            'variant_measure_value' => '20.000',
            'variant_measure_unit' => 'kg',
            'unit_price' => '22000.00',
            'quantity' => 1,
            'line_total' => '22000.00',
        ]);

        Livewire::test(ProductVariantsRelationManager::class, [
            'ownerRecord' => $product,
            'pageClass' => EditProduct::class,
        ])->assertTableActionHidden('delete', $variant);

        $this->expectException(QueryException::class);
        $variant->delete();
    }

    public function test_product_admin_form_requires_name_slug_and_description(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(CreateProduct::class)
            ->call('create')
            ->assertHasFormErrors(['name', 'slug', 'description']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_product_admin_form_rejects_duplicate_sku_and_slug_but_allows_editing_the_same_record(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $product = Product::query()->create([
            'name' => 'Sản phẩm hiện có',
            'slug' => 'san-pham-hien-co',
            'sku' => 'EXISTING-001',
            'description' => 'Mô tả',
            'sort_order' => 0,
        ]);

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name' => 'Sản phẩm trùng',
                'slug' => 'san-pham-hien-co',
                'sku' => 'EXISTING-001',
                'summary' => null,
                'description' => 'Mô tả',
                'image_path' => null,
                'categories' => [],
                'brand_id' => null,
                'availability_status' => 'available',
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => 0,
            ])
            ->call('create')
            ->assertHasFormErrors(['slug', 'sku']);

        $this->assertDatabaseCount('products', 1);

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->fillForm(['name' => 'Sản phẩm hiện có đã sửa'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Sản phẩm hiện có đã sửa',
            'slug' => 'san-pham-hien-co',
            'sku' => 'EXISTING-001',
        ]);
    }

    public function test_brand_admin_form_respects_signed_order_column_limit(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(CreateBrand::class)
            ->fillForm(['name' => 'Nhãn vượt giới hạn', 'order' => 2147483648])
            ->call('create')
            ->assertHasFormErrors(['order']);

        $this->assertDatabaseMissing('brands', ['name' => 'Nhãn vượt giới hạn']);

        Livewire::test(CreateBrand::class)
            ->fillForm(['name' => 'Nhãn giới hạn', 'order' => 2147483647])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('brands', [
            'name' => 'Nhãn giới hạn',
            'order' => 2147483647,
        ]);
    }

    public function test_admin_can_only_advance_orders_through_allowed_statuses(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $order = Order::query()->create([
            'customer_name' => 'Khách hàng',
            'customer_email' => 'customer@example.test',
            'phone' => '0900 000 000',
            'address' => 'Địa chỉ',
            'delivery_area' => 'Khu vực mẫu',
            'notes' => 'Gọi trước khi giao',
            'status' => 'pending',
            'total' => '100.00',
        ]);

        Livewire::test(ViewOrder::class, ['record' => $order->getRouteKey()])
            ->assertSee('Gọi trước khi giao')
            ->assertSee('Khu vực mẫu');

        Livewire::test(ListOrders::class)
            ->callTableAction('updateStatus', $order, data: ['status' => 'confirmed'])
            ->assertHasNoTableActionErrors();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'confirmed']);

        Livewire::test(ListOrders::class)
            ->callTableAction('updateStatus', $order->fresh(), data: ['status' => 'delivered'])
            ->assertHasTableActionErrors(['status']);
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'confirmed']);

        Livewire::test(ListOrders::class)
            ->callTableAction('updateStatus', $order->fresh(), data: ['status' => 'preparing'])
            ->assertHasNoTableActionErrors();

        Livewire::test(ListOrders::class)
            ->callTableAction('updateStatus', $order->fresh(), data: ['status' => 'delivered'])
            ->assertHasNoTableActionErrors();

        $order = $order->fresh();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'delivered']);
        $this->assertSame([], $order->availableStatusTransitions());

        $this->expectException(ValidationException::class);
        $order->transitionTo('cancelled');
    }

    public function test_checkout_order_is_visible_to_admin_with_customer_and_item_details(): void
    {
        config(['ice_shop.order_email' => null]);

        $product = Product::query()->create([
            'name' => 'Đá viên đặt nhanh',
            'slug' => 'da-vien-dat-nhanh-admin',
            'description' => 'Mô tả',
            'sku' => 'ICE-ADMIN-01',
            'is_active' => true,
            'availability_status' => 'available',
        ]);
        $variant = $product->variants()->create([
            'name' => 'Bao',
            'measure_value' => '2.000',
            'measure_unit' => 'kg',
            'price' => '125.00',
            'is_active' => true,
        ]);

        $this->withCredentials()
            ->withCookie('cart', $this->cartCookie($product, $variant, 2))
            ->post(route('checkout.store'), [
                'customer_name' => 'Khách kiểm tra',
                'customer_email' => 'customer@example.test',
                'phone' => '0900 000 000',
                'address' => '12 Đường Mẫu',
                'delivery_area' => 'Khu vực khách cung cấp',
                'notes' => 'Gọi trước khi giao',
            ])
            ->assertRedirect(route('checkout.success'));

        $order = Order::query()->with('items')->firstOrFail();
        $this->assertSame('pending', $order->status);
        $this->assertCount(1, $order->items);
        $this->assertSame('250.00', $order->total);
        $this->assertSame('ICE-ADMIN-01', $order->items->first()->sku);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'product_name' => 'Đá viên đặt nhanh',
            'variant_name' => 'Bao',
            'unit_price' => '125.00',
            'quantity' => 2,
            'line_total' => '250.00',
        ]);

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(ListOrders::class)
            ->assertCanSeeTableRecords([$order]);

        Livewire::test(ViewOrder::class, ['record' => $order->getRouteKey()])
            ->assertSee('Khách kiểm tra')
            ->assertSee('0900 000 000')
            ->assertSee('12 Đường Mẫu')
            ->assertSee('Gọi trước khi giao')
            ->assertSee('Đá viên đặt nhanh')
            ->assertSee('Bao 2 kg')
            ->assertSee('ICE-ADMIN-01');
    }

    public function test_admin_can_create_brand_category_and_product_records(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(CreateBrand::class)
            ->fillForm([
                'name' => 'Nhãn hàng',
                'order' => 1,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $brand = Brand::query()->where('name', 'Nhãn hàng')->firstOrFail();
        $duplicateBrand = Brand::query()->create(['name' => 'Nhãn hàng']);
        $this->assertSame($brand->slug.'-2', $duplicateBrand->slug);

        Livewire::test(EditBrand::class, ['record' => $brand->getRouteKey()])
            ->fillForm(['name' => 'Nhãn hàng cập nhật'])
            ->call('save')
            ->assertHasNoFormErrors();

        Livewire::test(CreateCategory::class)
            ->fillForm([
                'name' => 'Danh mục mới',
                'slug' => 'danh-muc-moi',
                'parent_id' => null,
                'sort_order' => 1,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $category = Category::query()->where('slug', 'danh-muc-moi')->firstOrFail();
        Livewire::test(EditCategory::class, ['record' => $category->getRouteKey()])
            ->fillForm(['name' => 'Danh mục cập nhật'])
            ->call('save')
            ->assertHasNoFormErrors();

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name' => 'Sản phẩm mới',
                'slug' => 'san-pham-moi',
                'sku' => 'ADMIN-001',
                'summary' => 'Mô tả ngắn',
                'description' => 'Mô tả sản phẩm',
                'image_path' => null,
                'categories' => [$category->id],
                'brand_id' => $brand->id,
                'availability_status' => 'available',
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => 0,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('products', [
            'slug' => 'san-pham-moi',
            'brand_id' => $brand->id,
            'availability_status' => 'available',
        ]);
        $this->assertDatabaseHas('product_category', [
            'product_id' => Product::query()->where('slug', 'san-pham-moi')->value('id'),
            'category_id' => $category->id,
        ]);

        $product = Product::query()->where('slug', 'san-pham-moi')->firstOrFail();
        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->fillForm(['name' => 'Sản phẩm đã sửa'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Sản phẩm đã sửa',
        ]);

        Livewire::test(ListProducts::class)
            ->callTableAction('delete', $product)
            ->assertHasNoTableActionErrors();
        $this->assertDatabaseMissing('products', ['id' => $product->id]);

        $protectedProduct = Product::query()->create([
            'name' => 'Sản phẩm có đơn',
            'slug' => 'san-pham-co-don',
            'description' => 'Có chi tiết đơn hàng',
        ]);
        $order = Order::query()->create([
            'customer_name' => 'Khách hàng',
            'customer_email' => 'customer@example.test',
            'phone' => '0900',
            'address' => 'Địa chỉ',
            'status' => 'pending',
            'total' => '100.00',
        ]);
        OrderItem::query()->create([
            'order_id' => $order->id,
            'product_id' => $protectedProduct->id,
            'product_name' => $protectedProduct->name,
            'unit_price' => '100.00',
            'quantity' => 1,
            'line_total' => '100.00',
        ]);

        Livewire::test(ListProducts::class)
            ->assertTableActionHidden('delete', $protectedProduct);

        Livewire::test(ListBrands::class)
            ->callTableAction('delete', $duplicateBrand)
            ->assertHasNoTableActionErrors();
        $this->assertSoftDeleted('brands', ['id' => $duplicateBrand->id]);

        Livewire::test(ListCategories::class)
            ->callTableAction('delete', $category)
            ->assertHasNoTableActionErrors();
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    private function cartCookie(Product $product, ProductVariant $variant, int $quantity): string
    {
        return json_encode([
            $product->id.':'.$variant->id => [
                'product_id' => $product->id,
                'variant_id' => $variant->id,
                'quantity' => $quantity,
                'price_snapshot' => $variant->sale_price ?? $variant->price,
            ],
        ], JSON_THROW_ON_ERROR);
    }
}
