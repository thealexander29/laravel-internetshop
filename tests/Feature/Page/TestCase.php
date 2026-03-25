<?php

namespace Tests\Feature\Page;

use App\Services\BaseService;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected const DATABASE = 'pages';
    protected const INDEX_URI = '/admin/pages';
    protected const CREATE_URI = '/admin/pages/create';
    protected const STORE_URI = '/admin/pages';
    protected const EDIT_URI_TEMPLATE = '/admin/pages/{id}/edit';
    protected const SHOW_URI_TEMPLATE = '/admin/pages/{id}';
    protected const UPDATE_URI_TEMPLATE = '/admin/pages/{id}';
    protected const DELETE_URI_TEMPLATE = '/admin/pages/{id}';
    protected const API_SHOW_URI_TEMPLATE = '/api/pages/{code}';
    protected const SHOW_BY_CODE_CACHE_KEY_TEMPLATE = 'page:show_by_code:{code}';
    protected const PARENT_CACHE_KEY_TEMPLATE = 'page:parent:{id}';
    protected const CHILDREN_CACHE_KEY_TEMPLATE = 'page:children:{id}';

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

    protected function getApiShowUri(string $code): string
    {
        return str_replace('{code}', $code, self::API_SHOW_URI_TEMPLATE);
    }

    protected function getShowByCodeCacheKey(string $code): string
    {
        return str_replace('{code}', $code, self::SHOW_BY_CODE_CACHE_KEY_TEMPLATE);
    }

    protected function getParentCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::PARENT_CACHE_KEY_TEMPLATE);
    }

    protected function getChildrenCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::CHILDREN_CACHE_KEY_TEMPLATE);
    }

    protected function setUp(): void
    {
        parent::setUp();
        $baseService = new BaseService();
        Storage::fake($baseService->getStorageDisk());
    }
}
