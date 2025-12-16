<?php

return [
    [
        'name' => 'Productmanagers',
        'flag' => 'productmanager.index',
    ],
    [
        'name' => 'Create',
        'flag' => 'productmanager.create',
        'parent_flag' => 'productmanager.index',
    ],
    [
        'name' => 'Edit',
        'flag' => 'productmanager.edit',
        'parent_flag' => 'productmanager.index',
    ],
    [
        'name' => 'Delete',
        'flag' => 'productmanager.destroy',
        'parent_flag' => 'productmanager.index',
    ],

    //brands
    [
        'name' => 'Brands',
        'flag' => 'brands.index',
    ],
    [
        'name' => 'Create',
        'flag' => 'brands.create',
        'parent_flag' => 'brands.index',
    ],
    [
        'name' => 'Edit',
        'flag' => 'brands.edit',
        'parent_flag' => 'brands.index',
    ],
    [
        'name' => 'Delete',
        'flag' => 'brands.destroy',
        'parent_flag' => 'brands.index',
    ],

    // product attributes

    [
        'name' => 'Product attributes',
        'flag' => 'product_attributes.index',
    ],
    [
        'name' => 'Create',
        'flag' => 'product_attributes.create',
        'parent_flag' => 'product_attributes.index',
    ],
    [
        'name' => 'Edit',
        'flag' => 'product_attributes.edit',
        'parent_flag' => 'product_attributes.index',
    ],
    [
        'name' => 'Delete',
        'flag' => 'product_attributes.destroy',
        'parent_flag' => 'product_attributes.index',
    ],

    //product
    [
        'name' => 'Products',
        'flag' => 'products.index',
    ],
    [
        'name' => 'Create',
        'flag' => 'products.create',
        'parent_flag' => 'products.index',
    ],
    [
        'name' => 'Edit',
        'flag' => 'products.edit',
        'parent_flag' => 'products.index',
    ],
    [
        'name' => 'Delete',
        'flag' => 'products.destroy',
        'parent_flag' => 'products.index',
    ],

    //product_variants
    [
        'name' => 'Product variants',
        'flag' => 'product_variants.index',
    ],
    [
        'name' => 'Create',
        'flag' => 'product_variants.create',
        'parent_flag' => 'product_variants.index',
    ],
    [
        'name' => 'Edit',
        'flag' => 'product_variants.edit',
        'parent_flag' => 'product_variants.index',
    ],
    [
        'name' => 'Delete',
        'flag' => 'product_variants.destroy',
        'parent_flag' => 'product_variants.index',
    ],

    [
        'name' => 'Product images',
        'flag' => 'product_images.index',
    ],
    [
        'name' => 'Create',
        'flag' => 'product_images.create',
        'parent_flag' => 'product_images.index',
    ],
    [
        'name' => 'Edit',
        'flag' => 'product_images.edit',
        'parent_flag' => 'product_images.index',
    ],
    [
        'name' => 'Delete',
        'flag' => 'product_images.destroy',
        'parent_flag' => 'product_images.index',
    ],

    //product_option
    [
        'name' => 'Product options',
        'flag' => 'product_option.index',
    ],
    [
        'name' => 'Create',
        'flag' => 'product_option.create',
        'parent_flag' => 'product_option.index',
    ],
    [
        'name' => 'Edit',
        'flag' => 'product_option.edit',
        'parent_flag' => 'product_option.index',
    ],
    [
        'name' => 'Delete',
        'flag' => 'product_option.destroy',
        'parent_flag' => 'product_option.index',
    ],

    //sku
    [
        'name' => 'Product skus',
        'flag' => 'product_sku.index',
    ],
    [
        'name' => 'Create',
        'flag' => 'product_sku.create',
        'parent_flag' => 'product_sku.index',
    ],
    [
        'name' => 'Edit',
        'flag' => 'product_sku.edit',
        'parent_flag' => 'product_sku.index',
    ],
    [
        'name' => 'Delete',
        'flag' => 'product_sku.destroy',
        'parent_flag' => 'product_sku.index',
    ],


    [
        'name' => 'Stocks',
        'flag' => 'stock.index',
    ],
    [
        'name' => 'Create',
        'flag' => 'stock.create',
        'parent_flag' => 'stock.index',
    ],
    [
        'name' => 'Edit',
        'flag' => 'stock.edit',
        'parent_flag' => 'stock.index',
    ],
    [
        'name' => 'Delete',
        'flag' => 'stock.destroy',
        'parent_flag' => 'stock.index',
    ],

];
