<?php

namespace App\Services\User;

use App\Models\User;

interface UserServiceInterface
{
    public function storeUser(): User|false;

    public function updateUser(): User;

    public function deleteUser(): bool;
}
