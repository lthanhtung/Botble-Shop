<?php

namespace Botble\ProductManager\Models;

use Botble\Base\Casts\SafeContent;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;

class ProductAttributes extends BaseModel
{
    protected $table = 'product_attributes';

    protected $fillable = [
        'name',
        'status',
        'attribute_type', // kiểu thuộc tính
        'is_filterable',  // có dùng để lọc không
    ];

    protected $casts = [
        'status' => BaseStatusEnum::class,
        'name' => SafeContent::class,
        'is_filterable' => 'boolean',
    ];

//    public function attributeSets()
//    {
//        return $this->belongsToMany(
//            ProductAttributeSets::class,
//            'product_attribute_set_attributes',
//            'attribute_id',
//            'set_id'
//        )->withTimestamps();
//    }

    public function values()
    {
        return $this->hasMany(ProductAttributeValue::class, 'attribute_id');
    }
}
