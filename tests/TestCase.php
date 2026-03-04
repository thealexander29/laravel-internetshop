<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected const ADMIN_LOGIN_URI = '/admin/login';

    protected function getAdminLoginUri(): string
    {
        return self::ADMIN_LOGIN_URI;
    }

    protected function makeUser(): User
    {
        return User::query()->firstOrcreate([
            'email' => 'testuser@test.ru',
        ], [
            'name'     => 'Test User',
            'email'    => 'testuser@test.ru',
            'password' => 'testuser',
            'role' => User::ROLE_USER,
        ]);
    }

    protected function makeManagerUser(): User
    {
        return User::query()->firstOrcreate([
            'email' => 'testmanager@test.ru',
        ], [
            'name'     => 'Test Manager',
            'email'    => 'testmanager@test.ru',
            'password' => 'testmanager',
            'role'     => User::ROLE_MANAGER,
        ]);
    }

    protected function makeAdminUser(): User
    {
        return User::query()->firstOrcreate([
            'email' => 'testadmin@test.ru',
        ], [
            'name'     => 'Test Admin',
            'email'    => 'testadmin@test.ru',
            'password' => 'testadmin',
            'role'     => User::ROLE_ADMIN,
        ]);
    }

    protected function makeSuperAdminUser(): User
    {
        return User::query()->firstOrcreate([
            'email' => 'testsuperadmin@test.ru',
        ], [
            'name'     => 'Test Super Admin',
            'email'    => 'testsuperadmin@test.ru',
            'password' => 'testsuperadmin',
            'role'     => User::ROLE_SUPERADMIN,
        ]);
    }

    protected function actingAsUser(): TestCase
    {
        return $this->actingAs($this->makeUser());
    }

    protected function actingAsManager(): TestCase
    {
        return $this->actingAs($this->makeManagerUser());
    }

    protected function actingAsAdmin(): TestCase
    {
        return $this->actingAs($this->makeAdminUser());
    }

    protected function actingAsSuperAdmin(): TestCase
    {
        return $this->actingAs($this->makeSuperAdminUser());
    }
}
