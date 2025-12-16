<?php

namespace Botble\ProductManager\Models;

use Botble\Base\Casts\SafeContent;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;

class ProductSku extends BaseModel
{
    protected $table = 'product_skus';

    protected $fillable = [
        'value',
    ];

    protected $casts = [
        'status' => BaseStatusEnum::class,
        'name' => SafeContent::class,
    ];
}
