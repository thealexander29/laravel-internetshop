<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('/personal', \App\Http\Controllers\API\User\ShowController::class);
});

Route::post('/products', \App\Http\Controllers\API\Product\IndexController::class);
Route::get('/products/filters', \App\Http\Controllers\API\Product\FilterListController::class);
Route::get('/products/{product}', \App\Http\Controllers\API\Product\ShowController::class);

Route::post('/orders', \App\Http\Controllers\API\Order\StoreController::class);
