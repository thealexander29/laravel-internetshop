<?php // routes/breadcrumbs.php

// Note: Laravel will automatically resolve `Breadcrumbs::` without
// this import. This is nice for IDE syntax and refactoring.
use App\Models\Banner;
use App\Models\Category;
use App\Models\Color;
use App\Models\Group;
use App\Models\Mail;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\Shipping;
use App\Models\SubscriptionType;
use App\Models\Tag;
use App\Models\User;
use Diglactic\Breadcrumbs\Breadcrumbs;

// This import is also not required, and you could replace `BreadcrumbTrail $trail`
//  with `$trail`. This is nice for IDE type checking and completion.
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

// Main
Breadcrumbs::for('main', function (BreadcrumbTrail $trail) {
    $trail->push('Главная', route('main.index'));
});

// Main > Banners
Breadcrumbs::for('banners', function (BreadcrumbTrail $trail) {
    $trail->parent('main');
    $trail->push('Баннеры', route('banner.index'));
});
// Main > Banners > Create
Breadcrumbs::for('create_banner', function (BreadcrumbTrail $trail) {
    $trail->parent('banners');
    $trail->push('Добавить', route('banner.create'));
});
// Main > Banners > [Banner]
Breadcrumbs::for('banner', function (BreadcrumbTrail $trail, Banner $banner) {
    $trail->parent('banners');
    $trail->push($banner->title, route('banner.show', $banner));
});
// Main > Banners > [Banner] > Edit
Breadcrumbs::for('edit_banner', function (BreadcrumbTrail $trail, Banner $banner) {
    $trail->parent('banner', $banner);
    $trail->push('Редактировать', route('banner.edit', $banner));
});

// Main > Categories
Breadcrumbs::for('categories', function (BreadcrumbTrail $trail) {
    $trail->parent('main');
    $trail->push('Категории', route('category.index'));
});
// Main > Categories > Create
Breadcrumbs::for('create_category', function (BreadcrumbTrail $trail) {
    $trail->parent('categories');
    $trail->push('Добавить', route('category.create'));
});
// Main > Categories > [Category]
Breadcrumbs::for('category', function (BreadcrumbTrail $trail, Category $category) {
    $trail->parent('categories');
    $trail->push($category->title, route('category.show', $category));
});
// Main > Categories > [Category] > Edit
Breadcrumbs::for('edit_category', function (BreadcrumbTrail $trail, Category $category) {
    $trail->parent('category', $category);
    $trail->push('Редактировать', route('category.edit', $category));
});

// Main > Colors
Breadcrumbs::for('colors', function (BreadcrumbTrail $trail) {
    $trail->parent('main');
    $trail->push('Цвета', route('color.index'));
});
// Main > Colors > Create
Breadcrumbs::for('create_color', function (BreadcrumbTrail $trail) {
    $trail->parent('colors');
    $trail->push('Добавить', route('color.create'));
});
// Main > Colors > [Color]
Breadcrumbs::for('color', function (BreadcrumbTrail $trail, Color $color) {
    $trail->parent('colors');
    $trail->push($color->title, route('color.show', $color));
});
// Main > Colors > [Color] > Edit
Breadcrumbs::for('edit_color', function (BreadcrumbTrail $trail, Color $color) {
    $trail->parent('color', $color);
    $trail->push('Редактировать', route('color.edit', $color));
});

// Main > Groups
Breadcrumbs::for('groups', function (BreadcrumbTrail $trail) {
    $trail->parent('main');
    $trail->push('Группы', route('group.index'));
});
// Main > Groups > Create
Breadcrumbs::for('create_group', function (BreadcrumbTrail $trail) {
    $trail->parent('groups');
    $trail->push('Добавить', route('group.create'));
});
// Main > Groups > [Group]
Breadcrumbs::for('group', function (BreadcrumbTrail $trail, Group $group) {
    $trail->parent('groups');
    $trail->push($group->title, route('group.show', $group));
});
// Main > Groups > [Group] > Edit
Breadcrumbs::for('edit_group', function (BreadcrumbTrail $trail, Group $group) {
    $trail->parent('group', $group);
    $trail->push('Редактировать', route('group.edit', $group));
});

// Main > Mails
Breadcrumbs::for('mails', function (BreadcrumbTrail $trail) {
    $trail->parent('main');
    $trail->push('Рассылки', route('mail.index'));
});
// Main > Mails > Create
Breadcrumbs::for('create_mail', function (BreadcrumbTrail $trail) {
    $trail->parent('mails');
    $trail->push('Добавить', route('mail.create'));
});
// Main > Mails > [Mail]
Breadcrumbs::for('mail', function (BreadcrumbTrail $trail, Mail $mail) {
    $trail->parent('mails');
    $trail->push($mail->title, route('mail.show', $mail));
});
// Main > Mails > [Mail] > Edit
Breadcrumbs::for('edit_mail', function (BreadcrumbTrail $trail, Mail $mail) {
    $trail->parent('mail', $mail);
    $trail->push('Редактировать', route('mail.edit', $mail));
});

// Main > Menus
Breadcrumbs::for('menus', function (BreadcrumbTrail $trail) {
    $trail->parent('main');
    $trail->push('Меню', route('menu.index'));
});
// Main > Menus > Create
Breadcrumbs::for('create_menu', function (BreadcrumbTrail $trail) {
    $trail->parent('menus');
    $trail->push('Добавить', route('menu.create'));
});
// Main > Menus > [Menu]
Breadcrumbs::for('menu', function (BreadcrumbTrail $trail, Menu $menu) {
    $trail->parent('menus');
    $trail->push($menu->title, route('menu.show', $menu));
});
// Main > Menus > [Menu] > Edit
Breadcrumbs::for('edit_menu', function (BreadcrumbTrail $trail, Menu $menu) {
    $trail->parent('menu', $menu);
    $trail->push('Редактировать', route('menu.edit', $menu));
});

// Main > Orders
Breadcrumbs::for('orders', function (BreadcrumbTrail $trail) {
    $trail->parent('main');
    $trail->push('Заказы', route('order.index'));
});
// Main > Orders > [Order]
Breadcrumbs::for('order', function (BreadcrumbTrail $trail, Order $order) {
    $trail->parent('orders');
    $trail->push("Заказ #{$order->id}", route('order.show', $order));
});
// Main > Orders > [Order] > Edit
Breadcrumbs::for('edit_order', function (BreadcrumbTrail $trail, Order $order) {
    $trail->parent('order', $order);
    $trail->push('Редактировать', route('order.edit', $order));
});

// Main > Pages
Breadcrumbs::for('pages', function (BreadcrumbTrail $trail) {
    $trail->parent('main');
    $trail->push('Страницы сайта', route('page.index'));
});
// Main > Pages > Create
Breadcrumbs::for('create_page', function (BreadcrumbTrail $trail) {
    $trail->parent('pages');
    $trail->push('Добавить', route('page.create'));
});
// Main > Pages > [Page]
Breadcrumbs::for('page', function (BreadcrumbTrail $trail, Page $page) {
    $trail->parent('pages');
    $trail->push($page->title, route('page.show', $page));
});
// Main > Pages > [Page] > Edit
Breadcrumbs::for('edit_page', function (BreadcrumbTrail $trail, Page $page) {
    $trail->parent('page', $page);
    $trail->push('Редактировать', route('page.edit', $page));
});

// Main > Payments
Breadcrumbs::for('payments', function (BreadcrumbTrail $trail) {
    $trail->parent('main');
    $trail->push('Оплаты', route('payment.index'));
});
// Main > Payments > Create
Breadcrumbs::for('create_payment', function (BreadcrumbTrail $trail) {
    $trail->parent('payments');
    $trail->push('Добавить', route('payment.create'));
});
// Main > Payments > [Payment]
Breadcrumbs::for('payment', function (BreadcrumbTrail $trail, Payment $payment) {
    $trail->parent('payments');
    $trail->push($payment->title, route('payment.show', $payment));
});
// Main > Payments > [Payment] > Edit
Breadcrumbs::for('edit_payment', function (BreadcrumbTrail $trail, Payment $payment) {
    $trail->parent('payment', $payment);
    $trail->push('Редактировать', route('payment.edit', $payment));
});

// Main > Products
Breadcrumbs::for('products', function (BreadcrumbTrail $trail) {
    $trail->parent('main');
    $trail->push('Продукты', route('product.index'));
});
// Main > Products > Create
Breadcrumbs::for('create_product', function (BreadcrumbTrail $trail) {
    $trail->parent('products');
    $trail->push('Добавить', route('product.create'));
});
// Main > Products > [Product]
Breadcrumbs::for('product', function (BreadcrumbTrail $trail, Product $product) {
    $trail->parent('products');
    $trail->push($product->title, route('product.show', $product));
});
// Main > Products > [Product] > Edit
Breadcrumbs::for('edit_product', function (BreadcrumbTrail $trail, Product $product) {
    $trail->parent('product', $product);
    $trail->push('Редактировать', route('product.edit', $product));
});

// Main > ProductReviews
Breadcrumbs::for('product_reviews', function (BreadcrumbTrail $trail) {
    $trail->parent('main');
    $trail->push('Отзывы на продукты', route('product_review.index'));
});
// Main > ProductReviews > Create
Breadcrumbs::for('create_product_review', function (BreadcrumbTrail $trail) {
    $trail->parent('product_reviews');
    $trail->push('Добавить', route('product_review.create'));
});
// Main > ProductReviews > [ProductReview]
Breadcrumbs::for('product_review', function (BreadcrumbTrail $trail, ProductReview $productReview) {
    $trail->parent('product_reviews');
    $trail->push("Отзыв #{$productReview->id}", route('product_review.show', $productReview));
});
// Main > ProductReviews > [ProductReview] > Edit
Breadcrumbs::for('edit_product_review', function (BreadcrumbTrail $trail, ProductReview $productReview) {
    $trail->parent('product_review', $productReview);
    $trail->push('Редактировать', route('product_review.edit', $productReview));
});

// Main > Shippings
Breadcrumbs::for('shippings', function (BreadcrumbTrail $trail) {
    $trail->parent('main');
    $trail->push('Доставки', route('shipping.index'));
});
// Main > Shippings > Create
Breadcrumbs::for('create_shipping', function (BreadcrumbTrail $trail) {
    $trail->parent('shippings');
    $trail->push('Добавить', route('shipping.create'));
});
// Main > Shippings > [Shipping]
Breadcrumbs::for('shipping', function (BreadcrumbTrail $trail, Shipping $shipping) {
    $trail->parent('shippings');
    $trail->push($shipping->title, route('shipping.show', $shipping));
});
// Main > Shippings > [Shipping] > Edit
Breadcrumbs::for('edit_shipping', function (BreadcrumbTrail $trail, Shipping $shipping) {
    $trail->parent('shipping', $shipping);
    $trail->push('Редактировать', route('shipping.edit', $shipping));
});

// Main > Subscriptions
Breadcrumbs::for('subscriptions', function (BreadcrumbTrail $trail) {
    $trail->parent('main');
    $trail->push('Подписки', route('subscription.index'));
});

// Main > SubscriptionTypes
Breadcrumbs::for('subscription_types', function (BreadcrumbTrail $trail) {
    $trail->parent('main');
    $trail->push('Типы подписок', route('subscription_type.index'));
});
// Main > SubscriptionTypes > Create
Breadcrumbs::for('create_subscription_type', function (BreadcrumbTrail $trail) {
    $trail->parent('subscription_types');
    $trail->push('Добавить', route('subscription_type.create'));
});
// Main > SubscriptionTypes > [SubscriptionType]
Breadcrumbs::for('subscription_type', function (BreadcrumbTrail $trail, SubscriptionType $subscriptionType) {
    $trail->parent('subscription_types');
    $trail->push($subscriptionType->title, route('subscription_type.show', $subscriptionType));
});
// Main > SubscriptionTypes > [SubscriptionType] > Edit
Breadcrumbs::for('edit_subscription_type', function (BreadcrumbTrail $trail, SubscriptionType $subscriptionType) {
    $trail->parent('subscription_type', $subscriptionType);
    $trail->push('Редактировать', route('subscription_type.edit', $subscriptionType));
});

// Main > Tags
Breadcrumbs::for('tags', function (BreadcrumbTrail $trail) {
    $trail->parent('main');
    $trail->push('Теги', route('tag.index'));
});
// Main > Tags > Create
Breadcrumbs::for('create_tag', function (BreadcrumbTrail $trail) {
    $trail->parent('tags');
    $trail->push('Добавить', route('tag.create'));
});
// Main > Tags > [Tag]
Breadcrumbs::for('tag', function (BreadcrumbTrail $trail, Tag $tag) {
    $trail->parent('tags');
    $trail->push($tag->title, route('tag.show', $tag));
});
// Main > Tags > [Tag] > Edit
Breadcrumbs::for('edit_tag', function (BreadcrumbTrail $trail, Tag $tag) {
    $trail->parent('tag', $tag);
    $trail->push('Редактировать', route('tag.edit', $tag));
});

// Main > Users
Breadcrumbs::for('users', function (BreadcrumbTrail $trail) {
    $trail->parent('main');
    $trail->push('Пользователи', route('user.index'));
});
// Main > Users > Create
Breadcrumbs::for('create_user', function (BreadcrumbTrail $trail) {
    $trail->parent('users');
    $trail->push('Добавить', route('user.create'));
});
// Main > Users > [User]
Breadcrumbs::for('user', function (BreadcrumbTrail $trail, User $user) {
    $trail->parent('users');
    $trail->push("Пользователь #{$user->id}", route('user.show', $user));
});
// Main > Users > [User] > Edit
Breadcrumbs::for('edit_user', function (BreadcrumbTrail $trail, User $user) {
    $trail->parent('user', $user);
    $trail->push('Редактировать', route('user.edit', $user));
});
