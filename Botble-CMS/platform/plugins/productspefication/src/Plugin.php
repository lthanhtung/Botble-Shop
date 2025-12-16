<?php

namespace Botble\ProductSpefication;

use Illuminate\Support\Facades\Schema;
use Botble\PluginManagement\Abstracts\PluginOperationAbstract;

class Plugin extends PluginOperationAbstract
{
    public static function remove(): void
    {
        Schema::dropIfExists('Productspefications');
        Schema::dropIfExists('Productspefications_translations');

        Schema::dropIfExists('specification_groups');
        Schema::dropIfExists('specification_groups_translations');

        Schema::dropIfExists('specification_attributes');
        Schema::dropIfExists('specification_attributes_translations');
    }
}
