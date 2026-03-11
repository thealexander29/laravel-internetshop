<?php

namespace Tests\Feature\User;

use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected const DATABASE = 'users';
    protected const INDEX_URI = '/admin/users';
    protected const CREATE_URI = '/admin/users/create';
    protected const STORE_URI = '/admin/users';
    protected const EDIT_URI_TEMPLATE = '/admin/users/{id}/edit';
    protected const SHOW_URI_TEMPLATE = '/admin/users/{id}';
    protected const UPDATE_URI_TEMPLATE = '/admin/users/{id}';
    protected const DELETE_URI_TEMPLATE = '/admin/users/{id}';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }

    protected function getCreateUri(): string
    {
        return self::CREATE_URI;
    }

    protected function getStoreUri(): string
    {
        return self::STORE_URI;
    }

    protected function getEditUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::EDIT_URI_TEMPLATE);
    }

    protected function getShowUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::SHOW_URI_TEMPLATE);
    }

    protected function getUpdateUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::UPDATE_URI_TEMPLATE);
    }

    protected function getDeleteUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::DELETE_URI_TEMPLATE);
    }
}
