<?php

namespace Botble\ProductManager\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAttributeValue extends Model
{
    use HasFactory;

    protected $table = 'product_attribute_values';

    protected $fillable = [
        'attribute_id',
        'product_id',
        'value',
    ];

    // Quan hệ với ProductAttribute
    public function attribute()
    {
        return $this->belongsTo(ProductAttributes::class, 'attribute_id');
    }

    // Quan hệ với Product
    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }

    // === THÊM MỚI: Quan hệ ngược đến product_variant_values ===
    public function variantValues()
    {
        return $this->hasMany(ProductVariantValue::class, 'attribute_value_id');
    }
}
