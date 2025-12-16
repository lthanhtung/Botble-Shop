<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('productmanagers')) {
            Schema::create('productmanagers', function (Blueprint $table) {
                $table->id();
                $table->string('name', 255);
                $table->string('status', 60)->default('published');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('productmanagers_translations')) {
            Schema::create('productmanagers_translations', function (Blueprint $table) {
                $table->string('lang_code');
                $table->foreignId('productmanagers_id');
                $table->string('name', 255)->nullable();

                $table->primary(['lang_code', 'productmanagers_id'], 'productmanagers_translations_primary');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('productmanagers');
        Schema::dropIfExists('productmanagers_translations');
    }
};
