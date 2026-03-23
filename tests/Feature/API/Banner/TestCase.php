<?php

namespace Tests\Feature\API\Banner;

use Tests\Feature\API\TestCase as ApiTestCase;

class TestCase extends ApiTestCase
{
    protected const DATABASE = 'banners';
    protected const INDEX_URI = '/api/banners';
    protected const INDEX_CACHE_KEY_TEMPLATE = 'banners:index:{data}';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }

    protected function getIndexCacheKey(array $data): string
    {
        return str_replace('{data}', md5(json_encode($data)), self::INDEX_CACHE_KEY_TEMPLATE);
    }
}
