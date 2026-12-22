<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('categories')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->string('name', 255);
            $table->string('slug', 70)->unique();
            $table->string('image_path', 255)->nullable();
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();

            $table->index(['parent_id', 'sort_order'], 'categories_parent_sort_order_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
