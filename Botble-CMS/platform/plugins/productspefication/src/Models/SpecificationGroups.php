<?php

namespace Botble\ProductSpefication\Models;

use Botble\Base\Casts\SafeContent;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;

class SpecificationGroups extends BaseModel
{
    protected $table = 'specification_groups';

    protected $fillable = [
        'name',
        'status',
        'order',
    ];

    protected $casts = [
        'status' => BaseStatusEnum::class,
        'name' => SafeContent::class,
    ];

    public function attributes()
    {
        return $this->hasMany(SpecificationAttributes::class, 'group_id');
    }
}
