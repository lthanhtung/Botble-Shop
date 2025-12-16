<?php

namespace Botble\ProductManager\Models;

use Botble\Base\Casts\SafeContent;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;

class ProductOption extends BaseModel
{
    protected $table = 'product_options';

    protected $fillable = [
        'name',
        'option_type',
        'required',
        'status',
    ];

    protected $casts = [
        'status' => BaseStatusEnum::class,
        'name' => SafeContent::class,
    ];

    public function values()
    {
        return $this->hasMany(\Botble\ProductManager\Models\ProductOptionValues::class, 'option_id');
    }

    public function products(){
        return $this->belongsToMany(Products::class, 'product_has_options', 'product_id', 'option_id')
            ->withPivot('option_value_id')->withTimestamps();
    }
}
