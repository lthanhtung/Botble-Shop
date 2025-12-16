<?php

namespace Botble\ProductManager\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductHasOptions extends Model
{
    use HasFactory;
    protected $table = 'product_has_options';
    protected $fillable = [
        'product_id',
        'option_id',
        'option_value_id',
    ];

    public function product(){
        return $this->belongsTo(Products::class, 'product_id');
    }
    public function option(){
        return $this->belongsTo(ProductOption::class, 'option_id');
    }
    public function optionValue(){
        return $this->belongsTo(ProductOptionValues::class, 'option_value_id');
    }

}
