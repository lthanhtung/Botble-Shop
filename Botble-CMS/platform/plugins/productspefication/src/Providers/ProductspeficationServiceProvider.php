<?php

namespace Botble\ProductSpefication\Providers;

use Botble\Base\Supports\ServiceProvider;
use Botble\Base\Traits\LoadAndPublishDataTrait;
use Botble\Base\Facades\DashboardMenu;
use Botble\ProductSpefication\Models\Productspefication;

class ProductspeficationServiceProvider extends ServiceProvider
{
    use LoadAndPublishDataTrait;

    public function boot(): void
    {
        $this
            ->setNamespace('plugins/productspefication')
            ->loadHelpers()
            ->loadAndPublishConfigurations(['permissions'])
            ->loadAndPublishTranslations()
            ->loadRoutes()
            ->loadAndPublishViews()
            ->loadMigrations();

            if (defined('LANGUAGE_ADVANCED_MODULE_SCREEN_NAME')) {
                \Botble\LanguageAdvanced\Supports\LanguageAdvancedManager::registerModule(Productspefication::class, [
                    'name',
                ]);

                \Botble\LanguageAdvanced\Supports\LanguageAdvancedManager::registerModule(\Botble\ProductSpefication\Models\SpecificationGroups::class, [
                    'name',
                ]);

                \Botble\LanguageAdvanced\Supports\LanguageAdvancedManager::registerModule(\Botble\ProductSpefication\Models\SpecificationAttributes::class, [
                    'name',
                ]);

            }

            DashboardMenu::default()->beforeRetrieving(function () {
                DashboardMenu::registerItem([
                    'id' => 'cms-plugins-productspefication',
                    'priority' => 5,
                    'parent_id' => null,
                    'name' => 'plugins/productspefication::productspefication.name',
                    'icon' => 'ti ti-box',
                    'url' => route('productspefication.index'),
                    'permissions' => ['productspefication.index'],
                ]);
            });

        \Botble\Base\Facades\DashboardMenu::registerItem([
            'id' => 'cms-plugins-specification_groups',
            'priority' => 0,
            'parent_id' => 'cms-plugins-productspefication',
            'name' => 'plugins/productspefication::specification_groups.name',
            'icon' => null,
            'url' => route('specification_groups.index'),
            'permissions' => ['specification_groups.index'],
        ]);

        \Botble\Base\Facades\DashboardMenu::registerItem([
            'id' => 'cms-plugins-specification_attributes',
            'priority' => 0,
            'parent_id' => 'cms-plugins-productspefication',
            'name' => 'plugins/productspefication::specification_attributes.name',
            'icon' => null,
            'url' => route('specification_attributes.index'),
            'permissions' => ['specification_attributes.index'],
        ]);


    }
}
