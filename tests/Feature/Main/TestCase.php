<?php

namespace Tests\Feature\Main;

use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected function getIndexUri(): string
    {
        return self::ADMIN_INDEX_URI;
    }
}
