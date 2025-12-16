<?php

namespace Botble\ProductManager\Models;

use Botble\Base\Casts\SafeContent;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;

class ProductImages extends BaseModel
{
    protected $table = 'product_images';

    protected $fillable = [
        'product_id',
        'variant_id',
        'name',
        'image_url',
        'is_primary',
        'status',
    ];

    protected $casts = [
        'status' => BaseStatusEnum::class,
        'name' => SafeContent::class,
        'is_primary' => 'boolean',
    ];

    // Quan hệ với Product
    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }

    // Quan hệ với Variant
    public function variant()
    {
        return $this->belongsTo(ProductVariants::class, 'variant_id');
    }
}
