<?php

namespace Tests\Feature\API\Auth;

use Tests\Feature\API\TestCase as ApiTestCase;

class TestCase extends ApiTestCase
{
    protected const DATABASE = 'users';
    protected const LOGIN_URI = '/api/auth/login';
    protected const LOGOUT_URI = '/api/auth/logout';
    protected const REGISTER_URI = '/api/auth/register';

    protected function getLoginUri(): string
    {
        return self::LOGIN_URI;
    }

    protected function getLogoutUri(): string
    {
        return self::LOGOUT_URI;
    }

    protected function getRegisterUri(): string
    {
        return self::REGISTER_URI;
    }
}
