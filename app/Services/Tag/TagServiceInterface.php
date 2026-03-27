<?php

namespace App\Services\Tag;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Collection;

interface TagServiceInterface
{
    public function storeTag(array $data): Tag|false;

    public function updateTag(array $data): bool;

    public function deleteTag(): bool;

    public function getTags(): Collection;
}
