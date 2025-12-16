<?php

//

if (!function_exists('get_featured_product_categories')) {
    function get_featured_product_categories($limit)
    {
        $limit = 8;
        return \Botble\CategoryProduct\Models\Categoryproduct::where('status', 'published')
        //    ->whereNotNull('parent_id')
//            ->limit($limit)
            ->get();
    }
}
