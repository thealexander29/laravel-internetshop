<?php

namespace Tests\Feature\Category;

use App\Services\BaseService;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected const DATABASE = 'categories';
    protected const INDEX_URI = '/admin/categories';
    protected const CREATE_URI = '/admin/categories/create';
    protected const STORE_URI = '/admin/categories';
    protected const EDIT_URI_TEMPLATE = '/admin/categories/{id}/edit';
    protected const SHOW_URI_TEMPLATE = '/admin/categories/{id}';
    protected const UPDATE_URI_TEMPLATE = '/admin/categories/{id}';
    protected const DELETE_URI_TEMPLATE = '/admin/categories/{id}';
    protected const API_INDEX_URI = '/api/categories';
    protected const API_CATALOG_URI = '/api/menus/catalog';
    protected const API_SHOW_URI_TEMPLATE = '/api/categories/{code}';
    protected const API_PRODUCT_FILTER_LIST_URI = '/api/products/filters';
    protected const INDEX_CACHE_KEY = 'category:index';
    protected const CATALOG_CACHE_KEY = 'category:catalog';
    protected const SHOW_BY_ID_CACHE_KEY_TEMPLATE = 'category:show_by_id:{id}';
    protected const SHOW_BY_CODE_CACHE_KEY_TEMPLATE = 'category:show_by_code:{code}';
    protected const PRODUCT_CATEGORY_CACHE_KEY_TEMPLATE = 'product:category:{id}';
    protected const BANNER_CATEGORY_CACHE_KEY_TEMPLATE = 'banner:category:{id}';
    protected const PARENT_CACHE_KEY_TEMPLATE = 'category:parent:{id}';
    protected const CHILDREN_CACHE_KEY_TEMPLATE = 'category:children:{id}';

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

    protected function getApiCatalogUri(): string
    {
        return self::API_CATALOG_URI;
    }

    protected function getApiShowUri(string $code): string
    {
        return str_replace('{code}', $code, self::API_SHOW_URI_TEMPLATE);
    }

    protected function getApiProductFilterListUri(): string
    {
        return self::API_PRODUCT_FILTER_LIST_URI;
    }

    protected function getIndexCacheKey(): string
    {
        return self::INDEX_CACHE_KEY;
    }

    protected function getCatalogCacheKey(): string
    {
        return self::CATALOG_CACHE_KEY;
    }

    protected function getShowByIdCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::SHOW_BY_ID_CACHE_KEY_TEMPLATE);
    }

    protected function getShowByCodeCacheKey(string $code): string
    {
        return str_replace('{code}', $code, self::SHOW_BY_CODE_CACHE_KEY_TEMPLATE);
    }

    protected function getProductCategoryCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::PRODUCT_CATEGORY_CACHE_KEY_TEMPLATE);
    }

    protected function getBannerCategoryCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::BANNER_CATEGORY_CACHE_KEY_TEMPLATE);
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
