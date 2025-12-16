<?php

use Illuminate\Support\Facades\Route;

Route::group(['namespace' => 'App\Http\Controllers\API'], function () {
    Route::post('register', 'AuthenticationController@register')->name('register');
    Route::post('login', 'AuthenticationController@login')->name('login');
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', 'AuthenticationController@logout')->name('logout');
    });
});

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('/personal', \App\Http\Controllers\API\User\ShowController::class);
    Route::get('/personal/edit', \App\Http\Controllers\API\User\EditController::class);
    Route::patch('/personal', \App\Http\Controllers\API\User\UpdateController::class);
    Route::patch('/personal/password', \App\Http\Controllers\API\User\UpdatePasswordController::class);

    Route::get('/orders', \App\Http\Controllers\API\Order\IndexController::class);
    Route::post('/orders', \App\Http\Controllers\API\Order\StoreController::class);
    Route::patch('/order/{order}/click', [\App\Http\Controllers\API\Order\UpdateStatusController::class, 'click']);
    Route::patch('/order/{order}/cancel', [\App\Http\Controllers\API\Order\UpdateStatusController::class, 'cancel']);
    Route::patch('/order/{order}/pay', [\App\Http\Controllers\API\Order\UpdatePaymentStatusController::class, 'pay']);

    Route::post('/product_reviews', \App\Http\Controllers\API\ProductReview\StoreController::class);
    Route::get('/products/{product}/review', \App\Http\Controllers\API\ProductReview\ShowController::class);
});

Route::post('/banners', \App\Http\Controllers\API\Banner\IndexController::class);

Route::post('/cart', \App\Http\Controllers\API\Cart\IndexController::class);

Route::get('/categories', \App\Http\Controllers\API\Category\IndexController::class);
Route::get('/categories/{code}', \App\Http\Controllers\API\Category\ShowController::class);

Route::post('/menus', \App\Http\Controllers\API\Menu\IndexController::class);
Route::post('/menus/catalog', \App\Http\Controllers\API\Menu\CatalogController::class);

Route::post('/products', \App\Http\Controllers\API\Product\IndexController::class);
Route::post('/products/filters', \App\Http\Controllers\API\Product\FilterListController::class);
Route::get('/products/sorts', \App\Http\Controllers\API\Product\SortListController::class);
Route::post('/products/tabs', \App\Http\Controllers\API\Product\TabsController::class);
Route::get('/products/{sku}', \App\Http\Controllers\API\Product\ShowController::class);

Route::get('/product_reviews', \App\Http\Controllers\API\ProductReview\IndexController::class);
