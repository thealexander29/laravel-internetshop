<?php

namespace Tests\Feature\Menu;

use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected const DATABASE = 'menus';
    protected const INDEX_URI = '/admin/menus';
    protected const CREATE_URI = '/admin/menus/create';
    protected const STORE_URI = '/admin/menus';
    protected const EDIT_URI_TEMPLATE = '/admin/menus/{id}/edit';
    protected const SHOW_URI_TEMPLATE = '/admin/menus/{id}';
    protected const UPDATE_URI_TEMPLATE = '/admin/menus/{id}';
    protected const DELETE_URI_TEMPLATE = '/admin/menus/{id}';
    protected const API_INDEX_URI = '/api/menus';
    protected const KEYS_CACHE_KEY = 'menu:keys';
    protected const INDEX_CACHE_KEY_TEMPLATE = 'menu:index:{data}';
    protected const PARENT_CACHE_KEY_TEMPLATE = 'menu:parent:{id}';
    protected const CHILDREN_CACHE_KEY_TEMPLATE = 'menu:children:{id}';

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

    protected function getKeysCacheKey(): string
    {
        return self::KEYS_CACHE_KEY;
    }

    protected function getIndexCacheKey(array $data): string
    {
        return str_replace('{data}', md5(json_encode($data)), self::INDEX_CACHE_KEY_TEMPLATE);
    }

    protected function getParentCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::PARENT_CACHE_KEY_TEMPLATE);
    }

    protected function getChildrenCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::CHILDREN_CACHE_KEY_TEMPLATE);
    }
}
