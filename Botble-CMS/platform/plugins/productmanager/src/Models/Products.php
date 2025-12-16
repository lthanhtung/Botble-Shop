<?php

namespace Botble\ProductManager\Models;

use Botble\Base\Casts\SafeContent;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;
use Botble\CategoryProduct\Models\Categoryproduct;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Products extends BaseModel
{
    protected $table = 'products';

    protected $fillable = [
        'brand_id',
        'category_id',
        'name',
        'short_description',
        'description',
        'thumbnail',
        'price',
        'stock_status',
        'sku',
        'stock_quantity',
        'status',
    ];

    protected $casts = [
        'status' => BaseStatusEnum::class,
        'name' => SafeContent::class,
        'short_description' => SafeContent::class,
        'description' => SafeContent::class,
    ];

    // Quan hệ với Brand
    public function brand()
    {
        return $this->belongsTo(Brands::class);
    }

    // Quan hệ với Attribute Set
    public function category()
    {
        return $this->belongsTo(Categoryproduct::class, 'category_id');
    }

    public function images()
    {
        return $this->hasMany(ProductImages::class, 'product_id');
    }

    public function custom_attributes()
    {
        return $this->belongsToMany(ProductAttributes::class, 'product_attribute_product', 'product_id', 'attribute_id');
    }

    public function attributes()
    {
        return $this->belongsToMany(
            ProductAttributes::class,
            'product_attribute_product',
            'product_id',
            'attribute_id'
        )->withPivot('id')->withTimestamps();
    }

    public function attributeValues()
    {
        return $this->hasMany(ProductAttributeValue::class, 'product_id', 'id');
    }


    public function variants()
    {
        return $this->hasMany(ProductVariants::class, 'product_id');
    }

    public function options()
    {
        return $this->belongsToMany(ProductOption::class, 'product_has_options', 'product_id', 'option_id')
            ->withPivot('option_value_id')->withTimestamps();
    }

    public function optionValues()
    {
        return $this->belongsToMany(ProductOptionValues::class, 'product_has_options', 'product_id', 'option_value_id')
            ->withPivot('option_id')
            ->withTimestamps();
    }

    public function specifications()
    {
        return $this->hasMany(\Botble\ProductSpefication\Models\product_specifications::class, 'product_id');
    }

    //    public function generateSku(): string
    //    {
    //        $format = 'SW-[%s]-[%d]';
    //        $sku = str_replace(['[%s]', '[%S]'], strtoupper(Str::random(3)), $format);
    //        $sku = str_replace(['[%d]', '[%D]'], (string) mt_rand(1, 99999), $sku);
    //        while (static::query()->where('sku', $sku)->exists()) {
    //            $sku .= mt_rand(1000, 9999);
    //        }
    //        return $sku;
    //    }

    public function generateSku(): string
    {
        // 1️⃣ Lấy công thức từ bảng product_skus
        $skuTemplate = \Botble\ProductManager\Models\ProductSku::first()?->value ?? 'MF-[%S]-[%D]';
        // 2️⃣ Sinh giá trị thay thế
        $randomStr = strtoupper(Str::random(4)); // 4 ký tự ngẫu nhiên
        $randomNum = mt_rand(1000, 9999);       // 4 chữ số ngẫu nhiên

        // 3️⃣ Thay thế các placeholder trong công thức
        $sku = str_replace(['[%S]', '[%s]'], $randomStr, $skuTemplate);
        $sku = str_replace(['[%D]', '[%d]'], $randomNum, $sku);

        // 4️⃣ Đảm bảo SKU là duy nhất trong bảng products
        $originalSku = $sku;
        $counter = 1;
        while (static::query()->where('sku', $sku)->exists()) {
            $sku = $originalSku . '-' . $counter++;
        }

        return $sku;
    }
}
