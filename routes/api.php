<?php

use Illuminate\Support\Facades\Route;

Route::post('/products', \App\Http\Controllers\API\Product\IndexController::class);
Route::get('/products/filters', \App\Http\Controllers\API\Product\FilterListController::class);
Route::get('/products/{product}', \App\Http\Controllers\API\Product\ShowController::class);

Route::post('/orders', \App\Http\Controllers\API\Order\StoreController::class);
