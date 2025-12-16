<?php

namespace Botble\ProductSpefication\Models;

use Botble\Base\Casts\SafeContent;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\ProductManager\Models\Products;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class product_specifications extends Model
{
    use HasFactory;
    protected $table = 'product_specifications';
    protected $fillable = [
        'product_id',
        'attribute_id',
        'value',
        'status',
    ];
    protected $casts = [
        'status' => BaseStatusEnum::class,
        'value' => SafeContent::class,
    ];

    //     * Giá trị thuộc về sản phẩm nào
    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }

    public function attribute()
    {
        return $this->belongsTo(SpecificationAttributes::class, 'attribute_id');
    }
}
