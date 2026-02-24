<?php

namespace App\Services\Group;

use App\Models\Group;

interface GroupServiceInterface
{
    public function getProductsCacheKey(int $id): string;

    public function storeGroup(array $data): Group|false;

    public function updateGroup(array $data): bool;

    public function deleteGroup(): bool;
}
