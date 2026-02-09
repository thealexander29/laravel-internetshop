<?php

namespace App\Services\Menu;

use App\Models\Menu;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

interface MenuServiceInterface
{
    public function getParentCacheKey(string $code): string;

    public function getChildrenCacheKey(string $code): string;

    public function storeMenu(): Menu|false;

    public function updateMenu(): Menu;

    public function deleteMenu(): bool;

    public function getMainMenus(array $data): AnonymousResourceCollection;

    public function getCatalogMenus(): AnonymousResourceCollection;
}
