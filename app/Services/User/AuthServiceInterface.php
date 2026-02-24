<?php

namespace App\Services\User;

use App\Models\User;

interface AuthServiceInterface
{
    public function updateUser(): User|false;

    public function updateUserPassword(): User|false;

    public function isValidPassword(array $data): bool;

    public function registerUser(): User;

    public function makeTokenData(): array;

    public function createToken(): ?string;

    public function deleteTokens(): void;

    public function resetPassword(array $data): bool;
}
