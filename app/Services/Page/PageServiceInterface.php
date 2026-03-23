<?php

namespace App\Services\Page;

use App\Models\Page;
use Illuminate\Database\Eloquent\Collection;

interface PageServiceInterface
{
    public function storePage(): Page|false;

    public function updatePage(): bool;

    public function deletePage(): bool;

    public function getPageById(int $id): ?Page;

    public function getPageByCode(string $code): Page;

    public function getParent(Page $page): ?Page;

    public function getActiveChildren(Page $page): Collection;
}
