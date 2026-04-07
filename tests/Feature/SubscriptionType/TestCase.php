<?php

namespace Tests\Feature\SubscriptionType;

use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected const DATABASE = 'subscription_types';
    protected const INDEX_URI = '/admin/subscription_types';
    protected const CREATE_URI = '/admin/subscription_types/create';
    protected const STORE_URI = '/admin/subscription_types';
    protected const EDIT_URI_TEMPLATE = '/admin/subscription_types/{id}/edit';
    protected const SHOW_URI_TEMPLATE = '/admin/subscription_types/{id}';
    protected const UPDATE_URI_TEMPLATE = '/admin/subscription_types/{id}';
    protected const DELETE_URI_TEMPLATE = '/admin/subscription_types/{id}';
    protected const API_PERSONAL_URI = '/api/personal';
    protected const API_SUBSCRIPTION_STORE_URI = '/api/subscriptions';
    protected const INDEX_CACHE_KEY = 'subscription_type:index';
    protected const SHOW_BY_ID_CACHE_KEY_TEMPLATE = 'subscription_type:show_by_id:{id}';
    protected const SHOW_BY_CODE_CACHE_KEY_TEMPLATE = 'subscription_type:show_by_code:{code}';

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

    protected function getApiPersonalUri(): string
    {
        return self::API_PERSONAL_URI;
    }

    protected function getApiSubscriptionStoreUri(): string
    {
        return self::API_SUBSCRIPTION_STORE_URI;
    }

    protected function getIndexCacheKey(): string
    {
        return self::INDEX_CACHE_KEY;
    }

    protected function getShowByIdCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::SHOW_BY_ID_CACHE_KEY_TEMPLATE);
    }

    protected function getShowByCodeCacheKey(string $code): string
    {
        return str_replace('{code}', $code, self::SHOW_BY_CODE_CACHE_KEY_TEMPLATE);
    }
}
