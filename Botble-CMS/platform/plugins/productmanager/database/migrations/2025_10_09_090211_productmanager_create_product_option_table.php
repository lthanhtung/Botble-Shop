<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('product_options')) {
            Schema::create('product_options', function (Blueprint $table) {
                $table->id();
                $table->string('name', 255);
                $table->string('option_type', 255);
                $table->boolean('required')->default(false);
                $table->string('status', 60)->default('published');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('product_options_translations')) {
            Schema::create('product_options_translations', function (Blueprint $table) {
                $table->string('lang_code');
                $table->foreignId('product_options_id');
                $table->string('name', 255)->nullable();

                $table->primary(['lang_code', 'product_options_id'], 'product_options_translations_primary');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_options');
        Schema::dropIfExists('product_options_translations');
    }
};
