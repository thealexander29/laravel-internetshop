<?php

namespace App\Services\Tag;

use App\Models\Tag;

interface TagServiceInterface
{
    public function storeTag(array $data): Tag|false;

    public function updateTag(array $data): Tag;

    public function deleteTag(): bool;
}
