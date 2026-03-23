<?php

namespace App\Services\Menu;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Collection;

interface MenuServiceInterface
{
    public function storeMenu(): Menu|false;

    public function updateMenu(): Menu;

    public function deleteMenu(): bool;

    public function getMainMenus(array $data): Collection;

    public function getCatalogMenus(): Collection;

    public function getParent(Menu $menu): ?Menu;

    public function getActiveChildren(Menu $menu): Collection;
}
