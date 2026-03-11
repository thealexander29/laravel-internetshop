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
            'email' => 'test_user@test.ru',
        ], [
            'name'     => 'Test User',
            'email'    => 'test_user@test.ru',
            'password' => 'test_user',
            'role'     => User::ROLE_USER,
        ]);
    }

    protected function makeManagerUser(): User
    {
        return User::query()->firstOrcreate([
            'email' => 'test_manager@test.ru',
        ], [
            'name'     => 'Test Manager',
            'email'    => 'test_manager@test.ru',
            'password' => 'test_manager',
            'role'     => User::ROLE_MANAGER,
        ]);
    }

    protected function makeAdminUser(): User
    {
        return User::query()->firstOrcreate([
            'email' => 'test_admin@test.ru',
        ], [
            'name'     => 'Test Admin',
            'email'    => 'test_admin@test.ru',
            'password' => 'test_admin',
            'role'     => User::ROLE_ADMIN,
        ]);
    }

    protected function makeSuperAdminUser(): User
    {
        return User::query()->firstOrcreate([
            'email' => 'test_superadmin@test.ru',
        ], [
            'name'     => 'Test Super Admin',
            'email'    => 'test_superadmin@test.ru',
            'password' => 'test_superadmin',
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
