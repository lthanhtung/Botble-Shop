<?php

namespace Botble\ProductSpefication\Models;

use Botble\Base\Casts\SafeContent;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;

class SpecificationAttributes extends BaseModel
{
    protected $table = 'specification_attributes';

    protected $fillable = [
        'name',
        'group_id',
        'type',
        'options',
        'status',
    ];

    protected $casts = [
        'options' => 'array',
        'status' => BaseStatusEnum::class,
        'name' => SafeContent::class,
    ];

    public function group()
    {
        return $this->belongsTo(SpecificationGroups::class, 'group_id');
    }
    public function productSpecifications()
    {
        return $this->hasMany(product_specifications::class, 'attribute_id');
    }

}
