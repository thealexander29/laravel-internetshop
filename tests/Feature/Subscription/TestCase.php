<?php

namespace Tests\Feature\Subscription;

use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected const DATABASE = 'subscriptions';
    protected const INDEX_URI = '/admin/subscriptions';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }
}
