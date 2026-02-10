<?php

namespace App\Services\Menu;

use App\Models\Menu;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface MenuServiceInterface
{
    public function getParentCacheKey(int $id): string;

    public function getChildrenCacheKey(int $id): string;

    public function storeMenu(): Menu|false;

    public function updateMenu(): Menu;

    public function deleteMenu(): bool;

    public function getMainMenus(array $data): AnonymousResourceCollection;

    public function getCatalogMenus(): AnonymousResourceCollection;
}
