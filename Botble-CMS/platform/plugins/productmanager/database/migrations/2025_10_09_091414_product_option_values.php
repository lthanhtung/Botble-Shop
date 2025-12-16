<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_option_values', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('option_id');
            $table->string('value');
            $table->decimal('affect_price', 10, 2)->default(0);
            $table->tinyInteger('affect_type')->default(0); // 0 = fixed, 1 = percent
            $table->integer('order')->default(0);
            $table->timestamps();

            $table->foreign('option_id')->references('id')->on('product_options')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::dropIfExists('product_option_values');
    }
};
