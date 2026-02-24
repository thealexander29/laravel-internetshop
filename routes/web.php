<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix'     => 'admin',
], function () {
    Auth::routes([
        'confirm'      => false,
        'forgot'       => false,
        'login'        => true,
        'register'     => false,
        'reset'        => false,
        'verification' => false,
    ]);
});

Route::group([
    'prefix'     => 'admin',
    'middleware' => 'admin',
], function () {
    Route::get('/', \App\Http\Controllers\Main\IndexController::class)->name('main.index');
    Route::group(['prefix' => 'banners'], function () {
        Route::get('/', \App\Http\Controllers\Banner\IndexController::class)->name('banner.index');
        Route::get('/create', \App\Http\Controllers\Banner\CreateController::class)->name('banner.create');
        Route::post('/', \App\Http\Controllers\Banner\StoreController::class)->name('banner.store');
        Route::get('/{banner}/edit', \App\Http\Controllers\Banner\EditController::class)->name('banner.edit');
        Route::get('/{banner}', \App\Http\Controllers\Banner\ShowController::class)->name('banner.show');
        Route::patch('/{banner}', \App\Http\Controllers\Banner\UpdateController::class)->name('banner.update');
        Route::delete('/{banner}', \App\Http\Controllers\Banner\DeleteController::class)->name('banner.delete');
    });
    Route::group(['prefix' => 'categories'], function () {
        Route::get('/', \App\Http\Controllers\Category\IndexController::class)->name('category.index');
        Route::get('/create', \App\Http\Controllers\Category\CreateController::class)->name('category.create');
        Route::post('/', \App\Http\Controllers\Category\StoreController::class)->name('category.store');
        Route::get('/{category}/edit', \App\Http\Controllers\Category\EditController::class)->name('category.edit');
        Route::get('/{category}', \App\Http\Controllers\Category\ShowController::class)->name('category.show');
        Route::patch('/{category}', \App\Http\Controllers\Category\UpdateController::class)->name('category.update');
        Route::delete('/{category}', \App\Http\Controllers\Category\DeleteController::class)->name('category.delete');
    });
    Route::group(['prefix' => 'colors'], function () {
        Route::get('/', \App\Http\Controllers\Color\IndexController::class)->name('color.index');
        Route::get('/create', \App\Http\Controllers\Color\CreateController::class)->name('color.create');
        Route::post('/', \App\Http\Controllers\Color\StoreController::class)->name('color.store');
        Route::get('/{color}/edit', \App\Http\Controllers\Color\EditController::class)->name('color.edit');
        Route::get('/{color}', \App\Http\Controllers\Color\ShowController::class)->name('color.show');
        Route::patch('/{color}', \App\Http\Controllers\Color\UpdateController::class)->name('color.update');
        Route::delete('/{color}', \App\Http\Controllers\Color\DeleteController::class)->name('color.delete');
    });
    Route::group(['prefix' => 'groups'], function () {
        Route::get('/', \App\Http\Controllers\Group\IndexController::class)->name('group.index');
        Route::get('/create', \App\Http\Controllers\Group\CreateController::class)->name('group.create');
        Route::post('/', \App\Http\Controllers\Group\StoreController::class)->name('group.store');
        Route::get('/{group}/edit', \App\Http\Controllers\Group\EditController::class)->name('group.edit');
        Route::get('/{group}', \App\Http\Controllers\Group\ShowController::class)->name('group.show');
        Route::patch('/{group}', \App\Http\Controllers\Group\UpdateController::class)->name('group.update');
        Route::delete('/{group}', \App\Http\Controllers\Group\DeleteController::class)->name('group.delete');
    });
    Route::group(['prefix' => 'mails'], function () {
        Route::get('/', \App\Http\Controllers\Mail\IndexController::class)->name('mail.index');
        Route::get('/create', \App\Http\Controllers\Mail\CreateController::class)->name('mail.create');
        Route::post('/', \App\Http\Controllers\Mail\StoreController::class)->name('mail.store');
        Route::get('/{mail}/edit', \App\Http\Controllers\Mail\EditController::class)->name('mail.edit');
        Route::get('/{mail}', \App\Http\Controllers\Mail\ShowController::class)->name('mail.show');
        Route::patch('/{mail}', \App\Http\Controllers\Mail\UpdateController::class)->name('mail.update');
        Route::delete('/{mail}', \App\Http\Controllers\Mail\DeleteController::class)->name('mail.delete');
    });
    Route::group(['prefix' => 'menus'], function () {
        Route::get('/', \App\Http\Controllers\Menu\IndexController::class)->name('menu.index');
        Route::get('/create', \App\Http\Controllers\Menu\CreateController::class)->name('menu.create');
        Route::post('/', \App\Http\Controllers\Menu\StoreController::class)->name('menu.store');
        Route::get('/{menu}/edit', \App\Http\Controllers\Menu\EditController::class)->name('menu.edit');
        Route::get('/{menu}', \App\Http\Controllers\Menu\ShowController::class)->name('menu.show');
        Route::patch('/{menu}', \App\Http\Controllers\Menu\UpdateController::class)->name('menu.update');
        Route::delete('/{menu}', \App\Http\Controllers\Menu\DeleteController::class)->name('menu.delete');
    });
    Route::group(['prefix' => 'orders'], function () {
        Route::get('/', \App\Http\Controllers\Order\IndexController::class)->name('order.index');
        Route::get('/{order}/edit', \App\Http\Controllers\Order\EditController::class)->name('order.edit');
        Route::get('/{order}', \App\Http\Controllers\Order\ShowController::class)->name('order.show');
        Route::patch('/{order}', \App\Http\Controllers\Order\UpdateController::class)->name('order.update');
        Route::patch('/{order}/next', [\App\Http\Controllers\Order\UpdateStatusController::class, 'next'])->name('order.status.next');
        Route::patch('/{order}/complete', [\App\Http\Controllers\Order\UpdateStatusController::class, 'complete'])->name('order.status.complete');
        Route::patch('/{order}/reset', [\App\Http\Controllers\Order\UpdateStatusController::class, 'reset'])->name('order.status.reset');
        Route::patch('/{order}/cancel', [\App\Http\Controllers\Order\UpdateStatusController::class, 'cancel'])->name('order.status.cancel');
        Route::patch('/{order}/pay', [\App\Http\Controllers\Order\UpdatePaymentStatusController::class, 'pay'])->name('order.payment_status.pay');
        Route::patch('/{order}/refund', [\App\Http\Controllers\Order\UpdatePaymentStatusController::class, 'refund'])->name('order.payment_status.refund');
    });
    Route::group(['prefix' => 'pages'], function () {
        Route::get('/', \App\Http\Controllers\Page\IndexController::class)->name('page.index');
        Route::get('/create', \App\Http\Controllers\Page\CreateController::class)->name('page.create');
        Route::post('/', \App\Http\Controllers\Page\StoreController::class)->name('page.store');
        Route::get('/{page}/edit', \App\Http\Controllers\Page\EditController::class)->name('page.edit');
        Route::get('/{page}', \App\Http\Controllers\Page\ShowController::class)->name('page.show');
        Route::patch('/{page}', \App\Http\Controllers\Page\UpdateController::class)->name('page.update');
        Route::delete('/{page}', \App\Http\Controllers\Page\DeleteController::class)->name('page.delete');
    });
    Route::group(['prefix' => 'payments'], function () {
        Route::get('/', \App\Http\Controllers\Payment\IndexController::class)->name('payment.index');
        Route::get('/create', \App\Http\Controllers\Payment\CreateController::class)->name('payment.create');
        Route::post('/', \App\Http\Controllers\Payment\StoreController::class)->name('payment.store');
        Route::get('/{payment}/edit', \App\Http\Controllers\Payment\EditController::class)->name('payment.edit');
        Route::get('/{payment}', \App\Http\Controllers\Payment\ShowController::class)->name('payment.show');
        Route::patch('/{payment}', \App\Http\Controllers\Payment\UpdateController::class)->name('payment.update');
        Route::delete('/{payment}', \App\Http\Controllers\Payment\DeleteController::class)->name('payment.delete');
    });
    Route::group(['prefix' => 'products'], function () {
        Route::get('/', \App\Http\Controllers\Product\IndexController::class)->name('product.index');
        Route::get('/create', \App\Http\Controllers\Product\CreateController::class)->name('product.create');
        Route::post('/', \App\Http\Controllers\Product\StoreController::class)->name('product.store');
        Route::get('/{product}/edit', \App\Http\Controllers\Product\EditController::class)->name('product.edit');
        Route::get('/{product}', \App\Http\Controllers\Product\ShowController::class)->name('product.show');
        Route::patch('/{product}', \App\Http\Controllers\Product\UpdateController::class)->name('product.update');
        Route::delete('/{product}', \App\Http\Controllers\Product\DeleteController::class)->name('product.delete');
    });
    Route::group(['prefix' => 'product_reviews'], function () {
        Route::get('/', \App\Http\Controllers\ProductReview\IndexController::class)->name('product_review.index');
        Route::get('/create', \App\Http\Controllers\ProductReview\CreateController::class)->name('product_review.create');
        Route::post('/', \App\Http\Controllers\ProductReview\StoreController::class)->name('product_review.store');
        Route::get('/{productReview}/edit', \App\Http\Controllers\ProductReview\EditController::class)->name('product_review.edit');
        Route::get('/{productReview}', \App\Http\Controllers\ProductReview\ShowController::class)->name('product_review.show');
        Route::patch('/{productReview}', \App\Http\Controllers\ProductReview\UpdateController::class)->name('product_review.update');
        Route::delete('/{productReview}', \App\Http\Controllers\ProductReview\DeleteController::class)->name('product_review.delete');
    });
    Route::group(['prefix' => 'shippings'], function () {
        Route::get('/', \App\Http\Controllers\Shipping\IndexController::class)->name('shipping.index');
        Route::get('/create', \App\Http\Controllers\Shipping\CreateController::class)->name('shipping.create');
        Route::post('/', \App\Http\Controllers\Shipping\StoreController::class)->name('shipping.store');
        Route::get('/{shipping}/edit', \App\Http\Controllers\Shipping\EditController::class)->name('shipping.edit');
        Route::get('/{shipping}', \App\Http\Controllers\Shipping\ShowController::class)->name('shipping.show');
        Route::patch('/{shipping}', \App\Http\Controllers\Shipping\UpdateController::class)->name('shipping.update');
        Route::delete('/{shipping}', \App\Http\Controllers\Shipping\DeleteController::class)->name('shipping.delete');
    });
    Route::group(['prefix' => 'subscriptions'], function () {
        Route::get('/', \App\Http\Controllers\Subscription\IndexController::class)->name('subscription.index');
    });
    Route::group(['prefix' => 'subscription_types'], function () {
        Route::get('/', \App\Http\Controllers\SubscriptionType\IndexController::class)->name('subscription_type.index');
        Route::get('/create', \App\Http\Controllers\SubscriptionType\CreateController::class)->name('subscription_type.create');
        Route::post('/', \App\Http\Controllers\SubscriptionType\StoreController::class)->name('subscription_type.store');
        Route::get('/{subscriptionType}/edit', \App\Http\Controllers\SubscriptionType\EditController::class)->name('subscription_type.edit');
        Route::get('/{subscriptionType}', \App\Http\Controllers\SubscriptionType\ShowController::class)->name('subscription_type.show');
        Route::patch('/{subscriptionType}', \App\Http\Controllers\SubscriptionType\UpdateController::class)->name('subscription_type.update');
        Route::delete('/{subscriptionType}', \App\Http\Controllers\SubscriptionType\DeleteController::class)->name('subscription_type.delete');
    });
    Route::group(['prefix' => 'tags'], function () {
        Route::get('/', \App\Http\Controllers\Tag\IndexController::class)->name('tag.index');
        Route::get('/create', \App\Http\Controllers\Tag\CreateController::class)->name('tag.create');
        Route::post('/', \App\Http\Controllers\Tag\StoreController::class)->name('tag.store');
        Route::get('/{tag}/edit', \App\Http\Controllers\Tag\EditController::class)->name('tag.edit');
        Route::get('/{tag}', \App\Http\Controllers\Tag\ShowController::class)->name('tag.show');
        Route::patch('/{tag}', \App\Http\Controllers\Tag\UpdateController::class)->name('tag.update');
        Route::delete('/{tag}', \App\Http\Controllers\Tag\DeleteController::class)->name('tag.delete');
    });
    Route::group(['prefix' => 'users'], function () {
        Route::get('/', \App\Http\Controllers\User\IndexController::class)->name('user.index');
        Route::get('/create', \App\Http\Controllers\User\CreateController::class)->name('user.create');
        Route::post('/', \App\Http\Controllers\User\StoreController::class)->name('user.store');
        Route::get('/{user}/edit', \App\Http\Controllers\User\EditController::class)->name('user.edit');
        Route::get('/{user}', \App\Http\Controllers\User\ShowController::class)->name('user.show');
        Route::patch('/{user}', \App\Http\Controllers\User\UpdateController::class)->name('user.update');
        Route::delete('/{user}', \App\Http\Controllers\User\DeleteController::class)->name('user.delete');
    });
});

Route::get('{page}', \App\Http\Controllers\Client\IndexController::class)->where('page', '(.*)');
