<?php

namespace Botble\CategoryProduct\Models;

use Botble\Base\Casts\SafeContent;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;
use Botble\ProductManager\Models\Products;
use Illuminate\Database\Eloquent\Builder;

class Categoryproduct extends BaseModel
{
    protected $table = 'categoryproducts';

    protected $fillable = [
        'name',
        'description',
        'parent_id',
        'status',
        'image',
    ];

    protected $casts = [
        'status' => BaseStatusEnum::class,
        'name' => SafeContent::class,
    ];

    // === SCOPE: published() ===
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    // === SCOPE: root() ===
    public function scopeRoot(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }

    public function children()
    {
        return $this->hasMany(Categoryproduct::class,'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(Categoryproduct::class,'parent_id');
    }

    public function products(){
        return $this->hasMany(Products::class,'category_id');
    }
}
