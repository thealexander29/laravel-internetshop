<?php

namespace App\Services\Page;

use App\Models\Page;

interface PageServiceInterface
{
    public function getParentCacheKey(string $code): string;

    public function getChildrenCacheKey(string $code): string;

    public function storePage(): Page|false;

    public function updatePage(): Page;

    public function deletePage(): bool;

    public function getPageByCode(string $code): ?Page;
}
