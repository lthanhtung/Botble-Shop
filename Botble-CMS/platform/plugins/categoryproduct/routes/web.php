<?php

use Botble\Base\Facades\AdminHelper;
use Botble\CategoryProduct\Http\Controllers\CategoryproductController;
use Illuminate\Support\Facades\Route;

AdminHelper::registerRoutes(function () {
    Route::group(['prefix' => 'categoryproducts', 'as' => 'categoryproduct.'], function () {
        Route::resource('', CategoryproductController::class)->parameters(['' => 'categoryproduct']);
    });
});
