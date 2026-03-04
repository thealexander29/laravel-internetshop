<?php

namespace Tests\Feature\Tag;

use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected const DATABASE = 'tags';
    protected const INDEX_URI = '/admin/tags';
    protected const SHOW_URI_TEMPLATE = '/admin/tags/{id}';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }

    protected function getShowUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::SHOW_URI_TEMPLATE);
    }
}
