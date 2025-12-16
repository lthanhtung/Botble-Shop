<?php

use Botble\CategoryProduct\Models\Categoryproduct;
use Botble\Ecommerce\Facades\ProductCategoryHelper;
use Botble\Slug\Facades\SlugHelper;
use Botble\Widget\AbstractWidget;
use Illuminate\Support\Collection;

class ProductCategoriesWidget extends AbstractWidget
{
    // public function __construct()
    // {
    //     parent::__construct([
    //         'name' => __('Product Categories'),
    //         'description' => __('List of product categories'),
    //         'categories' => [],
    //     ]);
    // }

    // protected function data(): array|Collection
    // {
    //     $categoryIds = $this->getConfig('categories');

    //     if (empty($categoryIds)) {
    //         return [
    //             'categories' => [],
    //         ];
    //     }

    //     $categories = ProductCategoryHelper::getProductCategoriesWithUrl($categoryIds);

    //     return [
    //         'categories' => $categories,
    //     ];
    // }

    // protected function requiredPlugins(): array
    // {
    //     return ['ecommerce'];
    // }



    // Trên là code mẫu
    public function __construct()
    {
        parent::__construct([
            'name' => __('Category Products'),
            'description' => __('List of product categories from CategoryProduct plugin'),
            'categories' => [],
        ]);
    }

    protected function data(): array|Collection
    {
        $categoryIds = $this->getConfig('categories');

        if (empty($categoryIds)) {
            return [
                'categories' => [],
            ];
        }

        // Lấy danh sách các category theo ID, chỉ lấy các category đang hoạt động
        $categories = Categoryproduct::query()
            ->whereIn('id', $categoryIds)
            ->where('status', 'published')
            ->get()
            ->map(function ($category) {
                // Tạo URL dựa vào slug (nếu bạn dùng SlugHelper)
                $category->url = SlugHelper::getSlug($category);
                return $category;
            });

        return [
            'categories' => $categories,
        ];
    }

    protected function requiredPlugins(): array
    {
        return ['categoryproduct'];
    }
}
