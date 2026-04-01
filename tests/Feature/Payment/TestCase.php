<?php

namespace Tests\Feature\Payment;

use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected const DATABASE = 'payments';
    protected const INDEX_URI = '/admin/payments';
    protected const CREATE_URI = '/admin/payments/create';
    protected const STORE_URI = '/admin/payments';
    protected const EDIT_URI_TEMPLATE = '/admin/payments/{id}/edit';
    protected const SHOW_URI_TEMPLATE = '/admin/payments/{id}';
    protected const UPDATE_URI_TEMPLATE = '/admin/payments/{id}';
    protected const DELETE_URI_TEMPLATE = '/admin/payments/{id}';
    protected const API_CART_INDEX_URI = '/api/cart';
    protected const INDEX_CACHE_KEY = 'payment:index';
    protected const SHOW_CACHE_KEY_TEMPLATE = 'payment:show:{id}';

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
