<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('product_variants')) {
            Schema::create('product_variants', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
                $table->string('name', 255);
                $table->string('sku', 100)->unique();
                $table->decimal('price', 12, 2)->default(0);
                $table->integer('stock_quantity')->default(0);
                $table->string('thumbnail', 255)->nullable();
                $table->string('status', 60)->default('published');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('product_variants_translations')) {
            Schema::create('product_variants_translations', function (Blueprint $table) {
                $table->string('lang_code');
                $table->foreignId('product_variants_id')->constrained('product_variants')->onDelete('cascade');
                $table->string('name', 255)->nullable();

                $table->primary(['lang_code', 'product_variants_id'], 'product_variants_translations_primary');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants_translations');
        Schema::dropIfExists('product_variants');
    }
};
