<?php

namespace Tests\Feature\API\Menu;

use Tests\Feature\API\TestCase as ApiTestCase;

class TestCase extends ApiTestCase
{
    protected const INDEX_URI = '/api/menus';
    protected const CATALOG_URI = '/api/menus/catalog';
    protected const INDEX_CACHE_KEY_TEMPLATE = 'menu:index:{data}';
    protected const CATALOG_CACHE_KEY = 'category:catalog';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }

    protected function getCatalogUri(): string
    {
        return self::CATALOG_URI;
    }

    protected function getIndexCacheKey(array $data): string
    {
        return str_replace('{data}', md5(json_encode($data)), self::INDEX_CACHE_KEY_TEMPLATE);
    }

    protected function getCatalogCacheKey(): string
    {
        return self::CATALOG_CACHE_KEY;
    }
}
