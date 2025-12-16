<?php

namespace Botble\ProductManager\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductOptionValues extends Model
{
    use HasFactory;
    protected $table = 'product_option_values';
    protected $fillable = [
        'option_id',
        'is_primary',
        'value',
        'affect_price',
        'affect_type',
        'order'
    ];

    public function option()
    {
        return $this->belongsTo(ProductOption::class, 'option_id');
    }
    public function products()
    {
        return $this->belongsToMany(Products::class, 'product_has_options', 'product_id', 'option_id')
            ->withPivot('option_id')->withTimestamps();

    }
}
