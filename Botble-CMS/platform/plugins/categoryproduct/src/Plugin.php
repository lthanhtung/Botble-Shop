<?php

namespace Botble\CategoryProduct;

use Illuminate\Support\Facades\Schema;
use Botble\PluginManagement\Abstracts\PluginOperationAbstract;

class Plugin extends PluginOperationAbstract
{
    public static function remove(): void
    {
        Schema::dropIfExists('Categoryproducts');
        Schema::dropIfExists('Categoryproducts_translations');
    }
}
