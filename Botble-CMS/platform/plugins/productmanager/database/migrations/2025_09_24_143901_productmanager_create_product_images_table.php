<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('product_images')) {
            Schema::create('product_images', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->nullable()->constrained('products')->onDelete('cascade');
                $table->foreignId('variant_id')->nullable()->constrained('product_variants')->onDelete('cascade');
                $table->string('name', 255)->nullable(); // giữ để SEO / mô tả ảnh
                $table->string('image_url', 255); // link ảnh
                $table->boolean('is_primary')->default(false);
                $table->string('status', 60)->default('published');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('product_images_translations')) {
            Schema::create('product_images_translations', function (Blueprint $table) {
                $table->string('lang_code');
                $table->foreignId('product_images_id')->constrained('product_images')->onDelete('cascade');
                $table->string('name', 255)->nullable();

                $table->primary(['lang_code', 'product_images_id'], 'product_images_translations_primary');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_images_translations');
        Schema::dropIfExists('product_images');
    }
};
