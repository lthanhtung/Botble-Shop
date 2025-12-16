<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('product_attributes')) {
            Schema::create('product_attributes', function (Blueprint $table) {
                $table->id();
                $table->string('name', 255);
                $table->string('status', 60)->default('published');
                $table->string('attribute_type', 50)->default('select'); // kiểu thuộc tính
                $table->boolean('is_filterable')->default(true); // có dùng để filter không
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('product_attributes_translations')) {
            Schema::create('product_attributes_translations', function (Blueprint $table) {
                $table->string('lang_code');
                $table->foreignId('product_attributes_id')->constrained('product_attributes')->onDelete('cascade');
                $table->string('name', 255)->nullable();

                $table->primary(['lang_code', 'product_attributes_id'], 'product_attributes_translations_primary');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_attributes_translations');
        Schema::dropIfExists('product_attributes');
    }
};
