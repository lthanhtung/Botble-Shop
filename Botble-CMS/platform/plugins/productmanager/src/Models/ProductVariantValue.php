<?php

namespace Botble\ProductManager\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariantValue extends Model
{
    use HasFactory;

    protected $table = 'product_variant_values';

    protected $fillable = [
        'variant_id',
        'attribute_value_id',
        'value',
    ];

    // Quan hệ tới ProductVariant
    public function variant()
    {
        return $this->belongsTo(ProductVariants::class, 'variant_id');
    }

    // Quan hệ tới ProductAttributeValue
    public function attributeValue()
    {
        return $this->belongsTo(ProductAttributeValue::class, 'attribute_value_id');
    }
}
