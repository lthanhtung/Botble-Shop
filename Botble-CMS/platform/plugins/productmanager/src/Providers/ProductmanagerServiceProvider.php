<?php

namespace Botble\ProductManager\Providers;

use Botble\Base\Supports\ServiceProvider;
use Botble\Base\Traits\LoadAndPublishDataTrait;
use Botble\Base\Facades\DashboardMenu;
use Botble\ProductManager\Models\Brands;
use Botble\ProductManager\Models\Productmanager;
use Botble\ProductManager\Models\Products;
use Botble\Slug\Facades\SlugHelper;

class ProductmanagerServiceProvider extends ServiceProvider
{
    use LoadAndPublishDataTrait;

    public function boot(): void
    {
        $this
            ->setNamespace('plugins/productmanager')
            ->loadHelpers()
            ->loadAndPublishConfigurations(['permissions'])
            ->loadAndPublishTranslations()
            ->loadRoutes()
            ->loadAndPublishViews()
            ->loadMigrations();

        if (defined('LANGUAGE_ADVANCED_MODULE_SCREEN_NAME')) {
            \Botble\LanguageAdvanced\Supports\LanguageAdvancedManager::registerModule(Productmanager::class, [
                'name',
            ]);

            \Botble\LanguageAdvanced\Supports\LanguageAdvancedManager::registerModule(\Botble\ProductManager\Models\Brands::class, [
                'name',
            ]);


            \Botble\LanguageAdvanced\Supports\LanguageAdvancedManager::registerModule(\Botble\ProductManager\Models\ProductAttributes::class, [
                'name',
            ]);

            \Botble\LanguageAdvanced\Supports\LanguageAdvancedManager::registerModule(\Botble\ProductManager\Models\Products::class, [
                'name',
            ]);

            \Botble\LanguageAdvanced\Supports\LanguageAdvancedManager::registerModule(\Botble\ProductManager\Models\ProductVariants::class, [
                'name',
            ]);

            \Botble\LanguageAdvanced\Supports\LanguageAdvancedManager::registerModule(\Botble\ProductManager\Models\ProductImages::class, [
                'name',
            ]);

            \Botble\LanguageAdvanced\Supports\LanguageAdvancedManager::registerModule(\Botble\ProductManager\Models\ProductOption::class, [
                'name',
            ]);

            \Botble\LanguageAdvanced\Supports\LanguageAdvancedManager::registerModule(\Botble\ProductManager\Models\ProductSku::class, [
                'name',
            ]);

            \Botble\LanguageAdvanced\Supports\LanguageAdvancedManager::registerModule(\Botble\ProductManager\Models\Products::class, [
                'name',
            ]);
        }

        DashboardMenu::default()->beforeRetrieving(function () {
            DashboardMenu::registerItem([
                'id' => 'cms-plugins-productmanager',
                'priority' => 5,
                'parent_id' => null,
                'name' => 'plugins/productmanager::productmanager.name',
                'icon' => 'ti ti-box',
                'url' => route('productmanager.index'),
                'permissions' => ['productmanager.index'],
            ]);
        });
        //Brands
        \Botble\Base\Facades\DashboardMenu::registerItem([
            'id' => 'cms-plugins-brands',
            'priority' => 0,
            'parent_id' => 'cms-plugins-productmanager',
            'name' => 'Brands',
            'icon' => 'fa-solid fa-tag',
            'url' => route('brands.index'),
            'permissions' => ['brands.index'],
        ]);

        //Product Attribute
        \Botble\Base\Facades\DashboardMenu::registerItem([
            'id' => 'cms-plugins-product_attributes',
            'priority' => 0,
            'parent_id' => 'cms-plugins-productmanager',
            'name' => 'Product Attributes',
            'icon' => 'fa-solid fa-gear',
            'url' => route('product_attributes.index'),
            'permissions' => ['product_attributes.index'],
        ]);

        //Product
        \Botble\Base\Facades\DashboardMenu::registerItem([
            'id' => 'cms-plugins-products',
            'priority' => 0,
            'parent_id' => 'cms-plugins-productmanager',
            'name' => 'Products',
            'icon' => 'fa-solid fa-cart-shopping',
            'url' => route('products.index'),
            'permissions' => ['products.index'],
        ]);


        // \Botble\Base\Facades\DashboardMenu::registerItem([
        //     'id' => 'cms-plugins-product_variants',
        //     'priority' => 0,
        //     'parent_id' => 'cms-plugins-productmanager',
        //     'name' => 'plugins/productmanager::product_variants.name',
        //     'icon' => 'fa-solid fa-shuffle',
        //     'url' => route('product_variants.index'),
        //     'permissions' => ['product_variants.index'],
        // ]);

        // \Botble\Base\Facades\DashboardMenu::registerItem([
        //     'id' => 'cms-plugins-product_images',
        //     'priority' => 0,
        //     'parent_id' => 'cms-plugins-productmanager',
        //     'name' => 'Product Images',
        //     'icon' => 'fa-solid fa-image',
        //     'url' => route('product_images.index'),
        //     'permissions' => ['product_images.index'],
        // ]);


        \Botble\Base\Facades\DashboardMenu::registerItem([
            'id' => 'cms-plugins-product_option',
            'priority' => 0,
            'parent_id' => 'cms-plugins-productmanager',
            'name' => 'plugins/productmanager::product_option.name',
            'icon' => 'ti ti-database',
            'url' => route('product_option.index'),
            'permissions' => ['product_option.index'],
        ]);

        \Botble\Base\Facades\DashboardMenu::registerItem([
            'id' => 'cms-plugins-product_sku',
            'priority' => 0,
            'parent_id' => 'cms-plugins-productmanager',
            'name' => 'plugins/productmanager::product_sku.name',
            'icon' => 'fa fa-hashtag',
            'url' => route('product_sku.index'),
            'permissions' => ['product_sku.index'],
        ]);

        \Botble\Base\Facades\DashboardMenu::registerItem([
            'id' => 'cms-plugins-stock',
            'priority' => 0,
            'parent_id' => 'cms-plugins-productmanager',
            'name' => 'plugins/productmanager::stock.name',
            'icon' => null,
            'url' => route('stock.index'),
            'permissions' => ['stock.index'],
        ]);

        // ✅ Đăng ký slug cho sản phẩm
        SlugHelper::registerModule(Products::class, 'Products');
        SlugHelper::setPrefix(Products::class, 'products');

        // ✅ Đăng ký slug cho hãng
        SlugHelper::registerModule(Brands::class, 'Brands');
        SlugHelper::setPrefix(Brands::class, 'products/brand');
    }
}
