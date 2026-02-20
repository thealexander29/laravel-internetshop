<?php

use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::group(['prefix' => 'email'], function () {
        Route::get(
            '/verify',
            \App\Http\Controllers\API\Auth\Verification\NoticeController::class
        )->name('verification.notice');
        Route::get(
            '/verify/{id}/{hash}',
            \App\Http\Controllers\API\Auth\Verification\VerifyController::class
        )->middleware(['signed'])->name('verification.verify');
        Route::get(
            '/verification-notification',
            \App\Http\Controllers\API\Auth\Verification\SendController::class
        )->middleware(['throttle:6,1'])->name('verification.send');
    });
    Route::group(['middleware' => 'verified'], function () {
        Route::group(['prefix' => 'auth'], function () {
            Route::post('/logout', \App\Http\Controllers\API\Auth\LogoutController::class);
        });
        Route::group(['prefix' => 'orders'], function () {
            Route::get('/', \App\Http\Controllers\API\Order\IndexController::class);
            Route::post('/', \App\Http\Controllers\API\Order\StoreController::class);
            Route::patch('/{order}/click', [\App\Http\Controllers\API\Order\UpdateStatusController::class, 'click']);
            Route::patch('/{order}/cancel', [\App\Http\Controllers\API\Order\UpdateStatusController::class, 'cancel']);
            Route::patch('/{order}/pay', [\App\Http\Controllers\API\Order\UpdatePaymentStatusController::class, 'pay']);
        });
        Route::group(['prefix' => 'personal'], function () {
            Route::get('/', \App\Http\Controllers\API\User\ShowController::class);
            Route::patch('/', \App\Http\Controllers\API\User\UpdateController::class);
            Route::patch('/password', \App\Http\Controllers\API\User\UpdatePasswordController::class);
        });
        Route::group(['prefix' => 'product_reviews'], function () {
            Route::post('/', \App\Http\Controllers\API\ProductReview\StoreController::class);
        });
        Route::group(['prefix' => 'products'], function () {
            Route::get('/{product}/review', \App\Http\Controllers\API\ProductReview\ShowController::class);
        });
    });
});
Route::group(['middleware' => 'guest'], function () {
    Route::group(['prefix' => 'auth'], function () {
        Route::post('/login', \App\Http\Controllers\API\Auth\LoginController::class);
        Route::post('/register', \App\Http\Controllers\API\Auth\RegisterController::class);
        Route::get(
            '/forgot-password',
            \App\Http\Controllers\API\Auth\Password\RequestController::class
        )->name('password.request');
        Route::post(
            '/forgot-password',
            \App\Http\Controllers\API\Auth\Password\EmailController::class
        )->name('password.email');
        Route::get(
            '/reset-password/{token}',
            \App\Http\Controllers\API\Auth\Password\ResetController::class
        )->name('password.reset');
        Route::post(
            '/reset-password',
            \App\Http\Controllers\API\Auth\Password\UpdateController::class
        )->name('password.update');
    });
});
Route::group(['prefix' => 'banners'], function () {
    Route::post('/', \App\Http\Controllers\API\Banner\IndexController::class);
});
Route::group(['prefix' => 'cart'], function () {
    Route::post('/', \App\Http\Controllers\API\Cart\IndexController::class);
});
Route::group(['prefix' => 'categories'], function () {
    Route::get('/', \App\Http\Controllers\API\Category\IndexController::class);
    Route::get('/{code}', \App\Http\Controllers\API\Category\ShowController::class);
});
Route::group(['prefix' => 'menus'], function () {
    Route::post('/', \App\Http\Controllers\API\Menu\IndexController::class);
    Route::post('/catalog', \App\Http\Controllers\API\Menu\CatalogController::class);
});
Route::group(['prefix' => 'pages'], function () {
    Route::get('/{code}', \App\Http\Controllers\API\Page\ShowController::class);
});
Route::group(['prefix' => 'products'], function () {
    Route::post('/', \App\Http\Controllers\API\Product\IndexController::class);
    Route::post('/filters', \App\Http\Controllers\API\Product\FilterListController::class);
    Route::get('/sorts', \App\Http\Controllers\API\Product\SortListController::class);
    Route::post('/tabs', \App\Http\Controllers\API\Product\TabsController::class);
    Route::get('/{sku}', \App\Http\Controllers\API\Product\ShowController::class);
});
Route::group(['prefix' => 'product_reviews'], function () {
    Route::get('/', \App\Http\Controllers\API\ProductReview\IndexController::class);
});
Route::group(['prefix' => 'subscriptions'], function () {
    Route::post('/', \App\Http\Controllers\API\Subscription\StoreController::class);
    Route::delete('/{code}', \App\Http\Controllers\API\Subscription\DeleteController::class);
});
Route::group(['prefix' => 'wishlist'], function () {
    Route::post('/', \App\Http\Controllers\API\Wishlist\IndexController::class);
});
