<?php

namespace App\Services\Group;

use App\Models\Group;

interface GroupServiceInterface
{
    public function storeGroup(array $data): Group|false;

    public function updateGroup(array $data): Group;

    public function deleteGroup(): bool;
}
