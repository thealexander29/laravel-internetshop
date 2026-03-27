<?php

namespace Tests\Feature\Color;

use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected const DATABASE = 'colors';
    protected const INDEX_URI = '/admin/colors';
    protected const CREATE_URI = '/admin/colors/create';
    protected const STORE_URI = '/admin/colors';
    protected const EDIT_URI_TEMPLATE = '/admin/colors/{id}/edit';
    protected const SHOW_URI_TEMPLATE = '/admin/colors/{id}';
    protected const UPDATE_URI_TEMPLATE = '/admin/colors/{id}';
    protected const DELETE_URI_TEMPLATE = '/admin/colors/{id}';
    protected const API_PRODUCT_FILTER_LIST_URI = '/api/products/filters';
    protected const INDEX_CACHE_KEY = 'color:index';
    protected const PRODUCT_COLORS_CACHE_KEY_TEMPLATE = 'product:colors:{id}';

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

    protected function getApiProductFilterListUri(): string
    {
        return self::API_PRODUCT_FILTER_LIST_URI;
    }

    protected function getIndexCacheKey(): string
    {
        return self::INDEX_CACHE_KEY;
    }

    protected function getProductColorsCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::PRODUCT_COLORS_CACHE_KEY_TEMPLATE);
    }
}
