<?php

use Botble\Base\Facades\AdminHelper;
use Botble\ProductSpefication\Http\Controllers\ProductspeficationController;
use Botble\ProductSpefication\Http\Controllers\SpecificationAttributesController;
use Botble\ProductSpefication\Http\Controllers\SpecificationGroupsController;
use Illuminate\Support\Facades\Route;

AdminHelper::registerRoutes(function () {
    Route::group(['prefix' => 'productspefications', 'as' => 'productspefication.'], function () {
        Route::resource('', ProductspeficationController::class)->parameters(['' => 'productspefication']);
    });

    Route::group(['prefix' => 'specification_groups', 'as' => 'specification_groups.'], function () {
        Route::resource('', SpecificationGroupsController::class)->parameters(['' => 'specification_groups']);
    });

    Route::group(['prefix' => 'specification_attributes', 'as' => 'specification_attributes.'], function () {
        Route::resource('', SpecificationAttributesController::class)->parameters(['' => 'specification_attributes']);
    });

});
