<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_catalog_searches_filters_and_hides_inactive_products(): void
    {
        $small = Product::query()->create([
            'name' => 'Nước đá viên nhỏ',
            'slug' => 'nuoc-da-vien-nho',
            'summary' => 'Đá viên nhỏ tinh khiết',
            'description' => 'Sản phẩm dùng thử',
            'price' => '999.00',
            'is_featured' => true,
            'is_active' => true,
        ]);
        $small->variants()->create([
            'name' => 'Bao 2kg',
            'price' => '10.00',
            'is_active' => true,
        ]);
        $large = Product::query()->create([
            'name' => 'Nước đá viên lớn',
            'slug' => 'nuoc-da-vien-lon',
            'summary' => 'Đá viên lớn',
            'description' => 'Sản phẩm khác',
            'price' => '20.00',
            'is_active' => true,
        ]);
        $large->variants()->create([
            'name' => 'Bao 5kg',
            'price' => '20.00',
            'is_active' => true,
        ]);
        Product::query()->create([
            'name' => 'Sản phẩm ẩn',
            'slug' => 'san-pham-an',
            'description' => 'Không được hiển thị',
            'is_active' => false,
        ]);

        $response = $this->getJson('/api/products?search=vi%C3%AAn&price=5_15&sort=price_asc&featured=1');

        $response->assertOk()
            ->assertJsonPath('data.0.slug', 'nuoc-da-vien-nho')
            ->assertJsonCount(1, 'data');
    }

    public function test_category_catalog_returns_only_assigned_active_products_and_load_more_is_paginated(): void
    {
        $category = Category::query()->create([
            'name' => 'Đá viên',
            'slug' => 'da-vien',
        ]);
        $product = Product::query()->create([
            'name' => 'Đá viên sạch',
            'slug' => 'da-vien-sach',
            'description' => 'Mô tả',
            'is_active' => true,
        ]);
        $product->categories()->attach($category);

        $this->getJson('/api/catalog/da-vien')
            ->assertOk()
            ->assertJsonPath('category.slug', 'da-vien')
            ->assertJsonPath('categoryOptions.0.slug', 'da-vien')
            ->assertJsonPath('products.data.0.slug', 'da-vien-sach');

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'da-vien');

        $this->getJson('/api/catalog-load-more/da-vien?page=1')
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'da-vien-sach')
            ->assertJsonPath('current_page', 1);
    }

    public function test_catalog_rejects_reversed_price_ranges_and_product_detail_requires_active_product(): void
    {
        Product::query()->create([
            'name' => 'Sản phẩm ẩn',
            'slug' => 'san-pham-an',
            'description' => 'Mô tả',
            'is_active' => false,
        ]);

        $this->getJson('/api/products?price=20_10')->assertUnprocessable();
        $this->getJson('/api/products/san-pham-an')->assertNotFound();
    }

    public function test_existing_public_product_routes_still_render_seeded_backend_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/san-pham')
            ->assertOk()
            ->assertViewHas('products', fn ($products): bool => $products->total() === 11);

        $this->get('/san-pham/nuoc-da-vuong')
            ->assertOk()
            ->assertViewHas('product', fn (Product $product): bool => $product->slug === 'nuoc-da-vuong')
            ->assertSee('Chưa có quy cách đang mở bán')
            ->assertDontSee('Thêm vào giỏ hàng');
    }
}
