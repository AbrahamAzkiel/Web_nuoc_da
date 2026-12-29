<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\IceShopCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IceShopCatalogSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_running_catalog_seeder_more_than_once_does_not_duplicate_categories_or_products(): void
    {
        $this->seed(IceShopCatalogSeeder::class);
        $this->seed(IceShopCatalogSeeder::class);

        $this->assertSame(3, Category::query()->count());
        $this->assertSame(6, Product::query()->count());
        $this->assertSame(6, \Illuminate\Support\Facades\DB::table('product_category')->count());

        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertSame(3, substr_count($html, 'class="category-card"'));
        $this->assertSame(3, substr_count($html, 'class="menu-category-link"'));
    }
}
