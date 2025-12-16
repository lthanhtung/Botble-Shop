<?php

namespace Botble\ProductManager;

use Illuminate\Support\Facades\Schema;
use Botble\PluginManagement\Abstracts\PluginOperationAbstract;

class Plugin extends PluginOperationAbstract
{
    public static function remove(): void
    {
        Schema::dropIfExists('Product-managers');
        Schema::dropIfExists('Productmanagers_translations');

        Schema::dropIfExists('brands');
        Schema::dropIfExists('brands_translations');

        Schema::dropIfExists('product_attribute_sets');
        Schema::dropIfExists('product_attribute_sets_translations');

        Schema::dropIfExists('product_attributes');
        Schema::dropIfExists('product_attributes_translations');

        Schema::dropIfExists('products');
        Schema::dropIfExists('products_translations');

        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('product_variants_translations');

        Schema::dropIfExists('product_images');
        Schema::dropIfExists('product_images_translations');

        Schema::dropIfExists('product_options');
        Schema::dropIfExists('product_options_translations');

        Schema::dropIfExists('product_skus');
        Schema::dropIfExists('product_skus_translations');
    }
}
