<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->foreignId('brand_id')->nullable()->constrained('brands')->onDelete('set null');
                $table->foreignId('category_id')->nullable()->constrained('categoryproducts')->onDelete('set null');
                $table->string('name', 255);
                $table->string('short_description', 500)->nullable();
                $table->text('description')->nullable();
                $table->string('thumbnail', 255)->nullable();
                $table->decimal('price', 12, 2)->default(0);
                $table->integer('stock_quantity')->default(0);
                $table->string('status', 60)->default('active');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('products_translations')) {
            Schema::create('products_translations', function (Blueprint $table) {
                $table->string('lang_code');
                $table->foreignId('products_id')->constrained('products')->onDelete('cascade');
                $table->string('name', 255)->nullable();

                $table->primary(['lang_code', 'products_id'], 'products_translations_primary');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('products_translations');
        Schema::dropIfExists('products');
    }
};
