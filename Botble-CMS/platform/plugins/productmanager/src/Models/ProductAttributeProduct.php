<?php

namespace Botble\ProductManager\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAttributeProduct extends Model
{
    use HasFactory;

    protected $table = 'product_attribute_product';

    protected $fillable = [
        'product_id',
        'attribute_id',
    ];

    /**
     * Quan hệ với bảng Products
     */
    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }

    /**
     * Quan hệ với bảng ProductAttributes
     */
    public function attribute()
    {
        return $this->belongsTo(ProductAttributes::class, 'attribute_id');
    }
}
