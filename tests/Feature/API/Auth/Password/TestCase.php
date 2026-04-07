<?php

namespace Tests\Feature\API\Auth\Password;

use Tests\Feature\API\Auth\TestCase as AuthTestCase;

class TestCase extends AuthTestCase
{
    protected const REQUEST_URI = '/api/auth/forgot-password';
    protected const EMAIL_URI = '/api/auth/forgot-password';
    protected const RESET_URI_TEMPLATE = '/api/auth/reset-password/{token}';
    protected const UPDATE_URI = '/api/auth/reset-password';

    protected function getRequestUri(): string
    {
        return self::REQUEST_URI;
    }

    protected function getEmailUri(): string
    {
        return self::EMAIL_URI;
    }

    protected function getResetUri(string $token): string
    {
        return str_replace('{token}', $token, self::RESET_URI_TEMPLATE);
    }

    protected function getUpdateUri(): string
    {
        return self::UPDATE_URI;
    }
}
