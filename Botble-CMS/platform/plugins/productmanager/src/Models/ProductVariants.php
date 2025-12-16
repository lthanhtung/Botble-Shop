<?php

namespace Botble\ProductManager\Models;

use Botble\Base\Casts\SafeContent;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;

class ProductVariants extends BaseModel
{
    protected $table = 'product_variants';

    protected $fillable = [
        'product_id',
        'name',
        'stock_status',
        'sku',
        'price',
        'stock_quantity',
        'thumbnail',
        'status',
    ];

    protected $casts = [
        'status' => BaseStatusEnum::class,
        'name' => SafeContent::class,
        'price' => 'decimal:2',
    ];

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }
    // app/Models/ProductVariant.php
    public function values()
    {
        return $this->hasMany(ProductVariantValue::class, 'variant_id');
    }
}
