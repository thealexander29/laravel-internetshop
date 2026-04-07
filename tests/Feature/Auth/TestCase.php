<?php

namespace Tests\Feature\Auth;

use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected function getLoginUri(): string
    {
        return self::ADMIN_LOGIN_URI;
    }

    protected function getLogoutUri(): string
    {
        return self::ADMIN_LOGOUT_URI;
    }
}
