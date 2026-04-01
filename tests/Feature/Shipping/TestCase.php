<?php

namespace Tests\Feature\Shipping;

use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected const DATABASE = 'shippings';
    protected const INDEX_URI = '/admin/shippings';
    protected const CREATE_URI = '/admin/shippings/create';
    protected const STORE_URI = '/admin/shippings';
    protected const EDIT_URI_TEMPLATE = '/admin/shippings/{id}/edit';
    protected const SHOW_URI_TEMPLATE = '/admin/shippings/{id}';
    protected const UPDATE_URI_TEMPLATE = '/admin/shippings/{id}';
    protected const DELETE_URI_TEMPLATE = '/admin/shippings/{id}';
    protected const API_CART_INDEX_URI = '/api/cart';
    protected const INDEX_CACHE_KEY = 'shipping:index';
    protected const SHOW_CACHE_KEY_TEMPLATE = 'shipping:show:{id}';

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

    protected function getApiCartIndexUri(): string
    {
        return self::API_CART_INDEX_URI;
    }

    protected function getIndexCacheKey(): string
    {
        return self::INDEX_CACHE_KEY;
    }

    protected function getShowCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::SHOW_CACHE_KEY_TEMPLATE);
    }
}
