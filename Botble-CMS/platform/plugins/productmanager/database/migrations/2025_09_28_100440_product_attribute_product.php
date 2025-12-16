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
        Schema::create('product_attribute_product', function (Blueprint $table) {
            $table->id(); // id tự tăng
            $table->unsignedBigInteger('product_id'); // Mã sản phẩm
            $table->unsignedBigInteger('attribute_id'); // Mã thuộc tính
            $table->timestamps(); // created_at, updated_at

            // Khóa ngoại
            $table->foreign('product_id')
                ->references('id')->on('products')
                ->onDelete('cascade');

            $table->foreign('attribute_id')
                ->references('id')->on('product_attributes')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_attribute_product');
    }
};
