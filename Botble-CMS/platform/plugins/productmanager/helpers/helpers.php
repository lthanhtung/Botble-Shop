<?php

//


use Botble\ProductManager\Models\Products;

if (!function_exists('get_featured_products')) {
    function get_featured_products(array $params = [])
    {
        $limit = $params['take'] ?? 10;

        // Lấy sản phẩm đang published
        $query = Products::query()
            ->where('status', 'published')
            ->orderByDesc('created_at')
            ->limit($limit);

        return $query->get();
    }
}
