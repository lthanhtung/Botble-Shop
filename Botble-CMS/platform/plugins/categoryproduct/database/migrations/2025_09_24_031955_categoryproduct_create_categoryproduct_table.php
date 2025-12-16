<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('categoryproducts')) {
            Schema::create('categoryproducts', function (Blueprint $table) {
                $table->id();
                $table->string('name', 255);
                $table->text('description')->nullable();
                $table->unsignedBigInteger('parent_id')->nullable();
                $table->foreign('parent_id')->references('id')->on('categoryproducts')->onDelete('set null');
                $table->string('status', 60)->default('published');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('categoryproducts_translations')) {
            Schema::create('categoryproducts_translations', function (Blueprint $table) {
                $table->string('lang_code');
                $table->foreignId('categoryproducts_id');
                $table->string('name', 255)->nullable();

                $table->primary(['lang_code', 'categoryproducts_id'], 'categoryproducts_translations_primary');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('categoryproducts');
        Schema::dropIfExists('categoryproducts_translations');
    }
};
