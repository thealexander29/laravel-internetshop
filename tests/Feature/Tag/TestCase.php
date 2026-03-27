<?php

namespace Tests\Feature\Tag;

use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected const DATABASE = 'tags';
    protected const INDEX_URI = '/admin/tags';
    protected const CREATE_URI = '/admin/tags/create';
    protected const STORE_URI = '/admin/tags';
    protected const EDIT_URI_TEMPLATE = '/admin/tags/{id}/edit';
    protected const SHOW_URI_TEMPLATE = '/admin/tags/{id}';
    protected const UPDATE_URI_TEMPLATE = '/admin/tags/{id}';
    protected const DELETE_URI_TEMPLATE = '/admin/tags/{id}';
    protected const API_PRODUCT_FILTER_LIST_URI = '/api/products/filters';
    protected const INDEX_CACHE_KEY = 'tag:index';
    protected const PRODUCT_TAGS_CACHE_KEY_TEMPLATE = 'product:tags:{id}';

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

    protected function getProductTagsCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::PRODUCT_TAGS_CACHE_KEY_TEMPLATE);
    }
}
