<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ProductCatalogSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_migrations_preserve_existing_seed_data_and_add_nullable_product_fields(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('company_profiles', 1);
        $this->assertDatabaseCount('products', 11);
        $this->assertDatabaseHas('products', [
            'slug' => 'nuoc-da-vuong',
            'name' => 'Nước Đá Vuông',
            'sku' => null,
            'quantity' => null,
            'price' => null,
            'sale_price' => null,
        ]);
        $this->assertTrue(Schema::hasColumns('products', [
            'sku',
            'quantity',
            'price',
            'sale_price',
        ]));
    }

    public function test_products_and_categories_expose_many_to_many_and_parent_relationships(): void
    {
        $parent = Category::query()->create([
            'name' => 'Danh mục gốc',
            'slug' => 'danh-muc-goc',
        ]);
        $child = Category::query()->create([
            'parent_id' => $parent->id,
            'name' => 'Danh mục con',
            'slug' => 'danh-muc-con',
        ]);
        $product = Product::query()->create([
            'name' => 'Sản phẩm kiểm tra',
            'slug' => 'san-pham-kiem-tra',
            'description' => 'Mô tả kiểm tra',
        ]);

        $child->products()->attach($product);

        $this->assertTrue($product->categories->contains('id', $child->id));
        $this->assertSame($parent->id, $child->parent->id);
        $this->assertTrue($parent->children->contains('id', $child->id));

        $parent->delete();
        $this->assertNull($child->fresh()->parent_id);

        $product->delete();
        $this->assertDatabaseMissing('product_category', [
            'product_id' => $product->id,
            'category_id' => $child->id,
        ]);
    }

    public function test_catalog_unique_constraints_reject_duplicate_slugs_skus_and_assignments(): void
    {
        $category = Category::query()->create([
            'name' => 'Danh mục',
            'slug' => 'danh-muc',
        ]);
        $product = Product::query()->create([
            'name' => 'Sản phẩm',
            'slug' => 'san-pham',
            'description' => 'Mô tả',
            'sku' => 'SKU-001',
        ]);

        $product->categories()->attach($category);

        $this->assertDuplicateRejected(fn () => Category::query()->create([
            'name' => 'Danh mục trùng',
            'slug' => 'danh-muc',
        ]));

        $this->assertDuplicateRejected(fn () => Product::query()->create([
            'name' => 'Sản phẩm khác',
            'slug' => 'san-pham-khac',
            'description' => 'Mô tả',
            'sku' => 'SKU-001',
        ]));

        $this->assertDuplicateRejected(fn () => $product->categories()->attach($category));
    }

    private function assertDuplicateRejected(callable $operation): void
    {
        $rejected = false;

        try {
            $operation();
        } catch (QueryException) {
            $rejected = true;
        }

        $this->assertTrue($rejected, 'Expected the database unique constraint to reject duplicate data.');
    }
}
