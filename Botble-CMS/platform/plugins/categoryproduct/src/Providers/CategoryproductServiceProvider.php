<?php

namespace Botble\CategoryProduct\Providers;

use Botble\Base\Supports\ServiceProvider;
use Botble\Base\Traits\LoadAndPublishDataTrait;
use Botble\Base\Facades\DashboardMenu;
use Botble\CategoryProduct\Models\Categoryproduct;
use Botble\Slug\Facades\SlugHelper;
use Botble\Theme\Facades\Theme;

class CategoryproductServiceProvider extends ServiceProvider
{
    use LoadAndPublishDataTrait;

    public function boot(): void
    {
        $this
            ->setNamespace('plugins/categoryproduct')
            ->loadHelpers()
            ->loadAndPublishConfigurations(['permissions'])
            ->loadAndPublishTranslations()
            ->loadRoutes()
            ->loadAndPublishViews()
            ->loadMigrations();

            if (defined('LANGUAGE_ADVANCED_MODULE_SCREEN_NAME')) {
                \Botble\LanguageAdvanced\Supports\LanguageAdvancedManager::registerModule(Categoryproduct::class, [
                    'name',
                ]);
            }

            DashboardMenu::default()->beforeRetrieving(function () {
                DashboardMenu::registerItem([
                    'id' => 'cms-plugins-categoryproduct',
                    'priority' => 5,
                    'parent_id' => null,
//                    'name' => 'plugins/categoryproduct::categoryproduct.name',
                    'name' => 'Categories',
                    'icon' => 'fa fa-folder',
                    'url' => route('categoryproduct.index'),
                    'permissions' => ['categoryproduct.index'],
                ]);
            });

//            Cách đăng ký shortCode ở Plugin,,,

        // 1️⃣ Đăng ký namespace view cho plugin
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'categoryproduct');

        // 2️⃣ Đăng ký shortcode frontend
        add_shortcode('category-list', __('Category List'), __('Danh sách category'), function ($shortCode) {
            return view('categoryproduct::short-codes.category-list', [
                'title' => $shortCode->title,
            ])->render();
        });

        // 3️⃣ Cấu hình admin cho shortcode
        shortcode()->setAdminConfig('category-list', function ($attributes) {
            return view('categoryproduct::short-codes.category-list-admin-config', compact('attributes'))->render();
        });

        // ✅ Đăng ký slug cho danh mục
        SlugHelper::registerModule(Categoryproduct::class, 'Categoryproduct');
        SlugHelper::setPrefix(Categoryproduct::class, 'products/category');
    }
}
