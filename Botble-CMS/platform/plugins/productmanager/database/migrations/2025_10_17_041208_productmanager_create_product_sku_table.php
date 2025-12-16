<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('product_skus')) {
            Schema::create('product_skus', function (Blueprint $table) {
                $table->id();
                $table->string('value', 255);
//                $table->string('status', 60)->default('published');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('product_skus_translations')) {
            Schema::create('product_skus_translations', function (Blueprint $table) {
                $table->string('lang_code');
                $table->foreignId('product_skus_id');
                $table->string('name', 255)->nullable();

                $table->primary(['lang_code', 'product_skus_id'], 'product_skus_translations_primary');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_skus');
        Schema::dropIfExists('product_skus_translations');
    }
};
