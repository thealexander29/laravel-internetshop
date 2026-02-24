<?php

namespace App\Services\User;

use App\Models\User;
use Illuminate\Support\Collection;

interface UserServiceInterface
{
    public function storeUser(): User|false;

    public function updateUser(): User|false;

    public function deleteUser(): bool;

    public function getUserSubscriptions(): Collection;

    public function getSubscriptionTypes(): Collection;
}
