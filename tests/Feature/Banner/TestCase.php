<?php

namespace Tests\Feature\Banner;

use App\Services\BaseService;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected const DATABASE = 'banners';
    protected const INDEX_URI = '/admin/banners';
    protected const CREATE_URI = '/admin/banners/create';
    protected const STORE_URI = '/admin/banners';
    protected const EDIT_URI_TEMPLATE = '/admin/banners/{id}/edit';
    protected const SHOW_URI_TEMPLATE = '/admin/banners/{id}';
    protected const UPDATE_URI_TEMPLATE = '/admin/banners/{id}';
    protected const DELETE_URI_TEMPLATE = '/admin/banners/{id}';
    protected const API_INDEX_URI = '/api/banners';
    protected const KEYS_CACHE_KEY = 'banner:keys';
    protected const INDEX_CACHE_KEY_TEMPLATE = 'banner:index:{data}';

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

    protected function setUp(): void
    {
        parent::setUp();
        $baseService = new BaseService();
        Storage::fake($baseService->getStorageDisk());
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
}
