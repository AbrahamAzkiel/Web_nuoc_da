<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('customers')) {
            Schema::create('customers', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('phone', 30)->unique();
                $table->string('email')->nullable();
                $table->string('address', 500)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
                $table->string('source', 20);
                $table->string('status', 20)->default('pending')->index();
                $table->string('delivery_address', 500);
                $table->decimal('total', 12, 2)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained()->cascadeOnDelete();
                $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
                $table->string('product_name');
                $table->string('sku', 100)->nullable();
                $table->unsignedInteger('quantity');
                $table->decimal('unit_price', 12, 2)->nullable();
                $table->decimal('line_total', 12, 2)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('shop_settings')) {
            Schema::create('shop_settings', function (Blueprint $table) {
                $table->id();
                $table->string('hero_label')->nullable();
                $table->string('hero_title')->nullable();
                $table->text('hero_description')->nullable();
                $table->string('intro_title')->nullable();
                $table->text('intro_description')->nullable();
                $table->string('phone', 50)->nullable();
                $table->string('zalo_url')->nullable();
                $table->string('address', 500)->nullable();
                $table->text('service_area')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('shop_settings');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('customers');
    }
};