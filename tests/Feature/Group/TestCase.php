<?php

namespace Tests\Feature\Group;

use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected const DATABASE = 'groups';
    protected const INDEX_URI = '/admin/groups';
    protected const CREATE_URI = '/admin/groups/create';
    protected const STORE_URI = '/admin/groups';
    protected const EDIT_URI_TEMPLATE = '/admin/groups/{id}/edit';
    protected const SHOW_URI_TEMPLATE = '/admin/groups/{id}';
    protected const UPDATE_URI_TEMPLATE = '/admin/groups/{id}';
    protected const DELETE_URI_TEMPLATE = '/admin/groups/{id}';
    protected const PRODUCT_GROUP_CACHE_KEY_TEMPLATE = 'product:group:{id}';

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

    protected function getProductGroupCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::PRODUCT_GROUP_CACHE_KEY_TEMPLATE);
    }
}
