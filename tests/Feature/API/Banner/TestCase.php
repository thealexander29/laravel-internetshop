<?php

namespace Tests\Feature\API\Banner;

use Tests\Feature\API\TestCase as ApiTestCase;

class TestCase extends ApiTestCase
{
    protected const DATABASE = 'banners';
    protected const INDEX_URI = '/api/banners';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }
}
