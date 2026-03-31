<?php

namespace Tests\Feature\ProductReview;

use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected const DATABASE = 'product_reviews';
    protected const INDEX_URI = '/admin/product_reviews';
    protected const CREATE_URI = '/admin/product_reviews/create';
    protected const STORE_URI = '/admin/product_reviews';
    protected const EDIT_URI_TEMPLATE = '/admin/product_reviews/{id}/edit';
    protected const SHOW_URI_TEMPLATE = '/admin/product_reviews/{id}';
    protected const UPDATE_URI_TEMPLATE = '/admin/product_reviews/{id}';
    protected const DELETE_URI_TEMPLATE = '/admin/product_reviews/{id}';
    protected const API_INDEX_URI = '/api/product_reviews';
    protected const API_SHOW_URI_TEMPLATE = '/api/products/{product_id}/review';
    protected const INDEX_CACHE_KEY = 'product_review:index';
    protected const SHOW_CACHE_KEY_TEMPLATE = 'product_review:show:{product_id}:{user_id}';
    protected const PRODUCT_CACHE_KEY_TEMPLATE = 'product_review:product:{product_id}:{user_id}';
    protected const PRODUCT_REVIEWS_CACHE_KEY_TEMPLATE = 'product:reviews:{id}';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }

    protected function getCreateUri(): string
    {
        return self::CREATE_URI;
    }

    protected function getStoreUri(): string
    {
        return self::STORE_URI;
    }

    protected function getEditUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::EDIT_URI_TEMPLATE);
    }

    protected function getShowUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::SHOW_URI_TEMPLATE);
    }

    protected function getUpdateUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::UPDATE_URI_TEMPLATE);
    }

    protected function getDeleteUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::DELETE_URI_TEMPLATE);
    }

    protected function getApiIndexUri(): string
    {
        return self::API_INDEX_URI;
    }

    protected function getApiShowUri(int $productId): string
    {
        return str_replace('{product_id}', $productId, self::API_SHOW_URI_TEMPLATE);
    }

    protected function getIndexCacheKey(): string
    {
        return self::INDEX_CACHE_KEY;
    }

    protected function getShowCacheKey(int $productId, int $userId): string
    {
        return str_replace(['{product_id}', '{user_id}'], [$productId, $userId], self::SHOW_CACHE_KEY_TEMPLATE);
    }

    protected function getProductCacheKey(int $productId, int $userId): string
    {
        return str_replace(['{product_id}', '{user_id}'], [$productId, $userId], self::PRODUCT_CACHE_KEY_TEMPLATE);
    }

    protected function getProductReviewsCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::PRODUCT_REVIEWS_CACHE_KEY_TEMPLATE);
    }
}
