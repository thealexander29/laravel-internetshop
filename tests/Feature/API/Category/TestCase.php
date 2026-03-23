<?php

namespace Tests\Feature\API\Category;

use Tests\Feature\API\TestCase as ApiTestCase;

class TestCase extends ApiTestCase
{
    protected const DATABASE = 'categories';
    protected const INDEX_URI = '/api/categories';
    protected const SHOW_URI_TEMPLATE = '/api/categories/{code}';
    protected const INDEX_CACHE_KEY = 'categories:index';
    protected const SHOW_CACHE_KEY_TEMPLATE = 'categories:show_by_code:{code}';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }

    protected function getShowUri(string $code): string
    {
        return str_replace('{code}', $code, self::SHOW_URI_TEMPLATE);
    }

    protected function getIndexCacheKey(): string
    {
        return self::INDEX_CACHE_KEY;
    }

    protected function getShowCacheKey(string $code): string
    {
        return str_replace('{code}', $code, self::SHOW_CACHE_KEY_TEMPLATE);
    }
}
