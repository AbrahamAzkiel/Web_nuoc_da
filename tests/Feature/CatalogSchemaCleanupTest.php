<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CatalogSchemaCleanupTest extends TestCase
{
    use RefreshDatabase;

    public function test_retired_catalog_tables_and_product_brand_reference_are_removed(): void
    {
        foreach ([
            'brands',
            'attributes',
            'attribute_values',
            'attribute_value_product',
            'labels',
            'label_product',
            'sliders',
        ] as $table) {
            $this->assertFalse(Schema::hasTable($table), "Unexpected legacy table: {$table}");
        }

        $this->assertFalse(Schema::hasColumn('products', 'brand_id'));
        $this->assertTrue(Schema::hasTable('categories'));
        $this->assertTrue(Schema::hasTable('products'));
        $this->assertTrue(Schema::hasTable('orders'));
        $this->assertTrue(Schema::hasTable('shop_settings'));
    }
}
