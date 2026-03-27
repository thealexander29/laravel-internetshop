<?php

namespace Tests\Feature\API\Menu;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Eloquent\Collection;
use Tests\Feature\API\TestCase as ApiTestCase;

class TestCase extends ApiTestCase
{
    protected const INDEX_URI = '/api/menus';
    protected const CATALOG_URI = '/api/menus/catalog';
    protected const KEYS_CACHE_KEY = 'menu:keys';
    protected const INDEX_CACHE_KEY_TEMPLATE = 'menu:index:{data}';
    protected const CATALOG_CACHE_KEY = 'category:catalog';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }

    protected function getCatalogUri(): string
    {
        return self::CATALOG_URI;
    }

    protected function getKeysCacheKey(): string
    {
        return self::KEYS_CACHE_KEY;
    }

    protected function getIndexCacheKey(array $data): string
    {
        return str_replace('{data}', md5(json_encode($data)), self::INDEX_CACHE_KEY_TEMPLATE);
    }

    protected function getCatalogCacheKey(): string
    {
        return self::CATALOG_CACHE_KEY;
    }

    protected function makeJsonTreeMenus(Collection $menus): array
    {
        return $menus->map(fn (Menu $menu) => $this->makeJsonTreeMenu($menu))->toArray();
    }

    protected function makeJsonTreeMenu(?Menu $menu): ?array
    {
        return $menu ? array_merge(
            $this->makeJsonMenu($menu),
            [
                'parent'   => $this->makeJsonMenu($menu->getParent()),
                'children' => $this->makeJsonChildrenMenus($menu->getActiveChildren()),
            ]
        ) : null;
    }

    protected function makeJsonMenu(?Menu $menu): ?array
    {
        return $menu ? [
            'id'     => $menu->id,
            'title'  => $menu->title,
            'url'    => $menu->url,
            'code'   => $menu->code,
            'type'   => $menu->type,
            'active' => $menu->active,
            'entity' => 'menu',
        ] : null;
    }

    protected function makeJsonChildrenMenus(Collection $menus): array
    {
        return $menus->map(fn (Menu $menu) => array_merge(
            $this->makeJsonMenu($menu),
            [
                'children' => $this->makeJsonChildrenMenus($menu->getActiveChildren()),
            ]
        ))->toArray();
    }

    protected function makeJsonTreeCatalogs(Collection $categories): array
    {
        return $categories->map(fn (Category $category) => $this->makeJsonTreeCatalog($category))->toArray();
    }

    protected function makeJsonTreeCatalog(?Category $category): ?array
    {
        return $category ? array_merge(
            $this->makeJsonCatalog($category),
            [
                'parent'   => $this->makeJsonCatalog($category->getParent()),
                'children' => $this->makeJsonChildrenCatalogs($category->getActiveChildren()),
            ]
        ) : null;
    }

    protected function makeJsonCatalog(?Category $category): ?array
    {
        return $category ? [
            'id'     => $category->id,
            'title'  => $category->title,
            'url'    => $category->url,
            'code'   => $category->code,
            'type'   => Menu::TYPE_CATALOG,
            'active' => $category->active,
            'entity' => 'category',
        ] : null;
    }

    protected function makeJsonChildrenCatalogs(Collection $menus): array
    {
        return $menus->map(fn (Category $category) => array_merge(
            $this->makeJsonCatalog($category),
            [
                'children' => $this->makeJsonChildrenCatalogs($category->getActiveChildren()),
            ]
        ))->toArray();
    }
}
