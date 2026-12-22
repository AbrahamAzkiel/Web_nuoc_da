<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->string('name');
            $table->decimal('measure_value', 10, 3)->nullable();
            $table->string('measure_unit', 24)->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->decimal('sale_price', 12, 2)->nullable();
            $table->boolean('is_active')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['product_id', 'name']);
            $table->index(['product_id', 'is_active', 'sort_order']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('availability_status', 24)->default('available')->index();
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->foreignId('product_variant_id')
                ->nullable()
                ->constrained('product_variants')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('variant_name')->nullable();
            $table->decimal('variant_measure_value', 10, 3)->nullable();
            $table->string('variant_measure_unit', 24)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['product_variant_id']);
            $table->dropColumn([
                'product_variant_id',
                'variant_name',
                'variant_measure_value',
                'variant_measure_unit',
            ]);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['availability_status']);
            $table->dropColumn('availability_status');
        });

        Schema::dropIfExists('product_variants');
    }
};
