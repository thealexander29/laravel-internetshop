<?php

namespace Tests\Feature\Product;

use App\Services\BaseService;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected const DATABASE = 'products';
    protected const INDEX_URI = '/admin/products';
    protected const CREATE_URI = '/admin/products/create';
    protected const STORE_URI = '/admin/products';
    protected const EDIT_URI_TEMPLATE = '/admin/products/{id}/edit';
    protected const SHOW_URI_TEMPLATE = '/admin/products/{id}';
    protected const UPDATE_URI_TEMPLATE = '/admin/products/{id}';
    protected const DELETE_URI_TEMPLATE = '/admin/products/{id}';
    protected const API_INDEX_URI = '/api/products';
    protected const API_SHOW_URI_TEMPLATE = '/api/products/{sku}';
    protected const API_FILTER_LIST_URI = '/api/products/filters';
    protected const API_TABS_URI = '/api/products/tabs';
    protected const API_SORT_LIST_URI = '/api/products/sorts';
    protected const API_CART_INDEX_URI = '/api/cart';
    protected const KEYS_CACHE_KEY = 'product:keys';
    protected const INDEX_CACHE_KEY_TEMPLATE = 'product:index:{data}';
    protected const SHOW_BY_ID_CACHE_KEY_TEMPLATE = 'product:show_by_id:{id}';
    protected const SHOW_BY_SKU_CACHE_KEY_TEMPLATE = 'product:show_by_sku:{sku}';
    protected const PRICES_CACHE_KEY = 'product:prices';
    protected const TAB_CACHE_KEY_TEMPLATE = 'product:tab:{data}';
    protected const CATEGORY_PRODUCTS_CACHE_KEY_TEMPLATE = 'category:products:{id}';
    protected const TAG_PRODUCTS_CACHE_KEY_TEMPLATE = 'tag:products:{id}';
    protected const COLOR_PRODUCTS_CACHE_KEY_TEMPLATE = 'color:products:{id}';
    protected const GROUP_PRODUCTS_CACHE_KEY_TEMPLATE = 'group:products:{id}';
    protected const BANNER_PRODUCT_CACHE_KEY_TEMPLATE = 'banner:product:{id}';
    protected const PRODUCT_REVIEW_PRODUCT_CACHE_KEY_TEMPLATE = 'product_review:product:{product_id}:{user_id}';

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

    protected function getApiShowUri(string $sku): string
    {
        return str_replace('{sku}', $sku, self::API_SHOW_URI_TEMPLATE);
    }

    protected function getApiFilterListUri(): string
    {
        return self::API_FILTER_LIST_URI;
    }

    protected function getApiTabsUri(): string
    {
        return self::API_TABS_URI;
    }

    protected function getApiSortListUri(): string
    {
        return self::API_SORT_LIST_URI;
    }

    protected function getApiCartIndexUri(): string
    {
        return self::API_CART_INDEX_URI;
    }

    protected function getKeysCacheKey(): string
    {
        return self::KEYS_CACHE_KEY;
    }

    protected function getIndexCacheKey(array $data): string
    {
        return str_replace('{data}', md5(json_encode($data)), self::INDEX_CACHE_KEY_TEMPLATE);
    }

    protected function getShowByIdCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::SHOW_BY_ID_CACHE_KEY_TEMPLATE);
    }

    protected function getShowBySkuCacheKey(string $sku): string
    {
        return str_replace('{sku}', $sku, self::SHOW_BY_SKU_CACHE_KEY_TEMPLATE);
    }

    protected function getPricesCacheKey(): string
    {
        return self::PRICES_CACHE_KEY;
    }

    protected function getTabCacheKey(array $data): string
    {
        return str_replace('{data}', md5(json_encode($data)), self::TAB_CACHE_KEY_TEMPLATE);
    }

    protected function getCategoryProductsCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::CATEGORY_PRODUCTS_CACHE_KEY_TEMPLATE);
    }

    protected function getTagProductsCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::TAG_PRODUCTS_CACHE_KEY_TEMPLATE);
    }

    protected function getColorProductsCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::COLOR_PRODUCTS_CACHE_KEY_TEMPLATE);
    }

    protected function getGroupProductsCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::GROUP_PRODUCTS_CACHE_KEY_TEMPLATE);
    }

    protected function getBannerProductCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::BANNER_PRODUCT_CACHE_KEY_TEMPLATE);
    }

    protected function getProductReviewProductCacheKey(int $productId, int $userId): string
    {
        return str_replace(
            ['{product_id}', '{user_id}'],
            [$productId, $userId],
            self::PRODUCT_REVIEW_PRODUCT_CACHE_KEY_TEMPLATE
        );
    }

    protected function setUp(): void
    {
        parent::setUp();
        $baseService = new BaseService();
        Storage::fake($baseService->getStorageDisk());
    }
}
