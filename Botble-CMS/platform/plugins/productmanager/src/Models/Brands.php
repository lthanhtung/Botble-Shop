<?php

namespace Botble\ProductManager\Models;

use Botble\Base\Casts\SafeContent;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;

class Brands extends BaseModel
{
    protected $table = 'brands'; // đổi từ productmanagers sang brands

    protected $fillable = [
        'name',
        'status',
        'logo',
        'description',
    ];

    protected $casts = [
        'status' => BaseStatusEnum::class,
        'name' => SafeContent::class,
        'description' => SafeContent::class,
    ];
}
