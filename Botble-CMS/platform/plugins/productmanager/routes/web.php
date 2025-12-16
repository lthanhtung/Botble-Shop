<?php

use Botble\Base\Facades\AdminHelper;
use Botble\ProductManager\Http\Controllers\BrandsController;
use Botble\ProductManager\Http\Controllers\CartController;
use Botble\ProductManager\Http\Controllers\CheckOutController;
use Botble\ProductManager\Http\Controllers\ProductAttributesController;
use Botble\ProductManager\Http\Controllers\ProductAttributeSetsController;
use Botble\ProductManager\Http\Controllers\ProductImagesController;
use Botble\ProductManager\Http\Controllers\ProductmanagerController;
use Botble\ProductManager\Http\Controllers\ProductOptionController;
use Botble\ProductManager\Http\Controllers\ProductsController;
use Botble\ProductManager\Http\Controllers\ProductSkuController;
use Botble\ProductManager\Http\Controllers\ProductsPublicController;
use Botble\ProductManager\Http\Controllers\ProductVariantsController;
use Botble\ProductManager\Http\Controllers\StockController;
use Botble\Theme\Facades\Theme;
use Illuminate\Support\Facades\Route;

AdminHelper::registerRoutes(function () {
    Route::group(['prefix' => 'productmanagers', 'as' => 'productmanager.'], function () {
        Route::resource('', ProductmanagerController::class)->parameters(['' => 'productmanager']);
    });

    Route::group(['prefix' => 'brands', 'as' => 'brands.'], function () {
        Route::resource('', BrandsController::class)->parameters(['' => 'brands']);
    });

    // product_attributes
    Route::group(['prefix' => 'product_attributes', 'as' => 'product_attributes.'], function () {
        Route::resource('', ProductAttributesController::class)->parameters(['' => 'product_attributes']);
    });
    //product
    Route::group(['prefix' => 'products', 'as' => 'products.'], function () {
        Route::resource('', ProductsController::class)->parameters(['' => 'products']);
    });

    Route::group(['prefix' => 'product_variants', 'as' => 'product_variants.'], function () {
        Route::resource('', ProductVariantsController::class)->parameters(['' => 'product_variants']);
    });

    Route::group(['prefix' => 'product_images', 'as' => 'product_images.'], function () {
        Route::resource('', ProductImagesController::class)->parameters(['' => 'product_images']);
    });

    Route::group(['prefix' => 'product_options', 'as' => 'product_option.'], function () {
        Route::resource('', ProductOptionController::class)->parameters(['' => 'product_option']);
    });

    Route::group(['prefix' => 'product_skus', 'as' => 'product_sku.'], function () {
        Route::resource('', ProductSkuController::class)->parameters(['' => 'product_sku']);
    });

    Route::group(['prefix' => 'stocks', 'as' => 'stock.'], function () {
        Route::resource('', StockController::class)->parameters(['' => 'stock']);
        Route::post('update-quantity', [StockController::class, 'updateQuantity'])->name('update_quantity'); // ← SỬA URL
        Route::get('logs', [StockController::class, 'getStockLogs'])->name('logs');
    });
});

Route::group(['middleware' => ['web', 'core']], function () {

    // Trang danh sách sản phẩm
    Route::get('/products', [ProductsPublicController::class, 'index'])
        ->name('public.products');

    // Trang chi tiết sản phẩm
    //    Route::get('/products/{id}', [ProductsPublicController::class, 'show'])
    //        ->name('public.products.show');
    Route::get('/products/{slug}', [ProductsPublicController::class, 'show'])
        ->name('public.products.show');


    //    // Lọc theo danh mục
    //    Route::get('/products/category/{id}', [ProductsPublicController::class, 'byCategory'])
    //        ->name('public.products.byCategory');
    //
    //    // Lọc theo hãng
    //    Route::get('/products/brand/{id}', [ProductsPublicController::class, 'byBrand'])
    //        ->name('public.products.byBrand');

    // ✅ Lọc theo danh mục (slug)
    Route::get('/products/category/{slug}', [ProductsPublicController::class, 'byCategory'])
        ->name('public.products.byCategory');

    // ✅ Lọc theo hãng (slug)
    Route::get('/products/brand/{slug}', [ProductsPublicController::class, 'byBrand'])
        ->name('public.products.byBrand');

    // Lọc theo khoảng giá (dạng ?min=...&max=...)
    Route::get('/products/filter/price', [ProductsPublicController::class, 'byPrice'])
        ->name('public.products.byPrice');

    Route::get('cart', [CartController::class, 'show'])->name('public.cart');
    // Add to cart
    Route::post('cart/add', [CartController::class, 'add'])->name('public.cart.add-to-cart');

    Route::post('cart/update', [CartController::class, 'update'])->name('public.cart.update');


    // AJAX: Lấy HTML giỏ hàng
    Route::get('ajax/cart', [CartController::class, 'ajaxCart'])->name('public.ajax.cart');

    // Xóa item
    Route::post('cart/remove', [CartController::class, 'remove'])->name('public.cart.remove');

    // Route::get('checkout', function () {
    //     return Theme::scope('ecommerce.checkout')->render();
    // })->name('public.checkout');

    Route::get('checkout', [CheckOutController::class, 'index'])
        ->name('public.checkout');

    // Xử lý đặt hàng
    Route::post('checkout', [CheckOutController::class, 'store'])
        ->name('public.checkout.store');

    Route::get('payment/momo/return', [CheckOutController::class, 'momoReturn'])
        ->name('payment.momo.return');
});
