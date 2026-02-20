<?php

namespace App\Services\User;

use App\Models\User;

interface AuthServiceInterface
{
    public function updateUser(): User;

    public function updateUserPassword(): User;

    public function isValidPassword(array $data): bool;

    public function registerUser(): User;

    public function makeTokenData(): array;

    public function createToken(): ?string;

    public function deleteTokens(): void;

    public function resetPassword(array $data): bool;
}
