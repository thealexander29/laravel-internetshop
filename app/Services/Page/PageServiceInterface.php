<?php

namespace App\Services\Page;

use App\Models\Page;

interface PageServiceInterface
{
    public function getParentCacheKey(int $id): string;

    public function getChildrenCacheKey(int $id): string;

    public function storePage(): Page|false;

    public function updatePage(): bool;

    public function deletePage(): bool;

    public function getPageById(int $id): ?Page;

    public function getPageByCode(string $code): ?Page;
}
