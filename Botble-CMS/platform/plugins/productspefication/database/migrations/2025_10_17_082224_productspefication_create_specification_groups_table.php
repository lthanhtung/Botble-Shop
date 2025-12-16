<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('specification_groups')) {
            Schema::create('specification_groups', function (Blueprint $table) {
                $table->id();
                $table->string('name', 255);
                $table->string('status', 60)->default('published');
                $table->integer('order')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('specification_groups_translations')) {
            Schema::create('specification_groups_translations', function (Blueprint $table) {
                $table->string('lang_code');
                $table->foreignId('specification_groups_id');
                $table->string('name', 255)->nullable();

                $table->primary(['lang_code', 'specification_groups_id'], 'specification_groups_translations_primary');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('specification_groups');
        Schema::dropIfExists('specification_groups_translations');
    }
};
