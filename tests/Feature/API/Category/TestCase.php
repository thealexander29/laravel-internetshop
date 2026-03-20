<?php

namespace Tests\Feature\API\Category;

use Tests\Feature\API\TestCase as ApiTestCase;

class TestCase extends ApiTestCase
{
    protected const DATABASE = 'categories';
    protected const INDEX_URI = '/api/categories';
    protected const SHOW_URI_TEMPLATE = '/api/categories/{code}';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }

    protected function getShowUri(string $code): string
    {
        return str_replace('{code}', $code, self::SHOW_URI_TEMPLATE);
    }
}
