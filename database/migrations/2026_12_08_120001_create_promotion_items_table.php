<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A qué aplica cada promoción (según promotions.applies_to).
     * Cada fila apunta exactamente a UNO de: producto, categoría, marca o departamento.
     */
    public function up(): void
    {
        Schema::create('promotion_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promotion_id')->constrained('promotions')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->cascadeOnDelete();
            $table->foreignId('brand_id')->nullable()->constrained('brands')->cascadeOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->cascadeOnDelete();

            $table->unique(['promotion_id', 'product_id']);
            $table->unique(['promotion_id', 'category_id']);
            $table->unique(['promotion_id', 'brand_id']);
            $table->unique(['promotion_id', 'department_id']);
        });

        DB::statement("
            ALTER TABLE promotion_items
            ADD CONSTRAINT promotion_items_single_target_check
            CHECK (num_nonnulls(product_id, category_id, brand_id, department_id) = 1)
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotion_items');
    }
};
