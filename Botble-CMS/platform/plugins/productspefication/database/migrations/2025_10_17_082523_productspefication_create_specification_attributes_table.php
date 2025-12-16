<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('specification_attributes')) {
            Schema::create('specification_attributes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('group_id')
                    ->constrained('specification_groups')
                    ->cascadeOnDelete();
                $table->string('name', 255);
                $table->string('type', 60)->default('text'); // text, number, select...
                $table->json('options')->nullable();
                $table->string('status', 60)->default('published');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('specification_attributes_translations')) {
            Schema::create('specification_attributes_translations', function (Blueprint $table) {
                $table->string('lang_code');
                $table->foreignId('specification_attributes_id');
                $table->string('name', 255)->nullable();

                $table->primary(['lang_code', 'specification_attributes_id'], 'specification_attributes_translations_primary');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('specification_attributes');
        Schema::dropIfExists('specification_attributes_translations');
    }
};
