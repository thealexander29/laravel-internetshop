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

Route::post('/products', \App\Http\Controllers\API\Product\IndexController::class);
Route::get('/products/filters', \App\Http\Controllers\API\Product\FilterListController::class);
Route::get('/products/sorts', \App\Http\Controllers\API\Product\SortListController::class);
Route::get('/products/{product}', \App\Http\Controllers\API\Product\ShowController::class);

Route::post('/cart', \App\Http\Controllers\API\Cart\IndexController::class);
Route::post('/shippings', \App\Http\Controllers\API\Shipping\IndexController::class);
Route::post('/payments', \App\Http\Controllers\API\Payment\IndexController::class);
