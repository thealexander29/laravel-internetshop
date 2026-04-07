<?php

namespace Tests\Feature\API;

use App\Models\Category;
use App\Models\Product;
use App\Models\Shipping;
use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected const MAIN_URI = '/';

    protected function getMainUri(): string
    {
        return self::MAIN_URI;
    }

    protected function makeJsonCategory(?Category $category): ?array
    {
        return $category ? [
            'id'                   => $category->id,
            'title'                => $category->title,
            'code'                 => $category->code,
            'image_url'            => $category->imageUrl,
            'background_image_url' => $category->backgroundImageUrl,
            'active'               => $category->active,
        ] : null;
    }

    protected function makeJsonProduct(?Product $product): ?array
    {
        return $product ? [
            'id'              => $product->id,
            'title'           => $product->title,
            'description'     => $product->description,
            'content'         => $product->content,
            'sku'             => $product->sku,
            'image_url'       => $product->imageUrl,
            'price'           => $product->price,
            'print_price'     => $product->printPrice,
            'old_price'       => $product->old_price,
            'print_old_price' => $product->printOldPrice,
            'count'           => $product->count,
            'new'             => $product->new,
            'hit'             => $product->hit,
            'sale'            => $product->sale,
            'print_sale'      => $product->printSale,
            'active'          => $product->active,
        ] : null;
    }

    protected function makeJsonIndexProduct(?Product $product): ?array
    {
        return $product ? array_merge($this->makeJsonProduct($product), [
            'category'        => $this->makeJsonCategory($product->getCategory()),
            'count_reviews'   => count($product->getActiveProductReviews()),
            'average_rating'  => $product->getAverageRating(),
        ]) : null;
    }

    protected function makeJsonShowProduct(?Product $product): ?array
    {
        return $product ? array_merge($this->makeJsonProduct($product), [
            'category'        => $this->makeJsonCategory($product->getCategory()),
            'product_images'  => [],
            'group_products'  => [],
            'tags'            => [],
            'reviews'         => [],
            'count_reviews'   => count($product->getActiveProductReviews()),
            'average_rating'  => $product->getAverageRating(),
        ]) : null;
    }

    protected function getDelivery(Shipping $shipping, float $cartTotal): float
    {
        return match ($shipping->code) {
            'courier' => $cartTotal < 5000 ? 100 : 0,
            'click'   => max(100, $cartTotal * 5 / 100),
            default   => 0,
        };
    }
}
