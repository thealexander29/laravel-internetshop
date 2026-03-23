<?php

namespace App\Services\Menu;

use App\Models\Menu;
use App\Services\BaseService;
use App\Services\Category\CategoryService;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class MenuService extends BaseService implements MenuServiceInterface
{
    const REDIS_KEY = 'menus';
    private ?Menu $menu = null;
    private MenuDataService $menuDataService;

    public function __construct(?Menu $menu = null, ?MenuDataService $menuDataService = null)
    {
        if ($menu) {
            $this->initFromMenu($menu, $menuDataService);
            return;
        }
        if ($menuDataService === null) {
            $menuDataService = new MenuDataService();
        }
        $this->initFromMenuDataService($menuDataService);
    }

    private function initFromMenu(Menu $menu, ?MenuDataService $menuDataService = null): void
    {
        if (empty($menuDataService)) {
            $menuDataService = new MenuDataService($this->getDataFromMenu($menu));
        }
        $this->initFromMenuDataService($menuDataService);
        $this->setMenu($menu);
    }

    private function getDataFromMenu(Menu $menu): array
    {
        return [
            'title'     => $menu->title,
            'url'       => $menu->url,
            'type'      => $menu->type,
            'active'    => $menu->active,
            'sort'      => $menu->sort,
            'parent_id' => $menu->parent_id,
        ];
    }

    private function initFromMenuDataService(MenuDataService $menuDataService): void
    {
        $this->setMenuDataService($menuDataService);
    }

    private function setMenuDataService(MenuDataService $menuDataService): void
    {
        $this->menuDataService = $menuDataService;
    }

    private function getMenu(): ?Menu
    {
        return $this->menu;
    }

    private function setMenu(Menu $menu): void
    {
        $this->menu = $menu;
    }

    private function getMenuDataService(): MenuDataService
    {
        return $this->menuDataService;
    }

    private function getDataCacheKey(array $data, string $type): string
    {
        $strData = md5(json_encode($data));
        $key = self::REDIS_KEY . ":{$type}:{$strData}";
        $this->registerDataCacheKey($key);
        return $key;
    }

    protected function getKeysCacheKey(): string
    {
        return self::REDIS_KEY . ":keys";
    }

    private function getIndexCacheKey(array $data): string
    {
        return $this->getDataCacheKey($data, 'index');
    }

    private function getCatalogCacheKey(): string
    {
        return self::REDIS_KEY . ":catalog";
    }

    private function getParentCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":parent:{$id}";
    }

    private function getChildrenCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":children:{$id}";
    }

    protected function refreshIndex(): void
    {
        $this->unregisterDataCacheKey();
        Cache::forget($this->getCatalogCacheKey());
    }

    protected function refreshShow(Menu $menu): void
    {
        $this->refreshShowById($menu->id);
    }

    private function refreshShowById(int $id): void
    {
        Cache::forget($this->getParentCacheKey($id));
        Cache::forget($this->getChildrenCacheKey($id));
    }

    protected function getIndexRelations(): array
    {
        return [
            ['service' => $this],
        ];
    }

    protected function getShowRelations(Model $model): array
    {
        return [
            ['service' => $this, 'model'  => $model->parent],
            ['service' => $this, 'models' => $model->activeChildren],
        ];
    }

    private function getMenuFormData(): array
    {
        $menuDataService = $this->getMenuDataService();
        return [
            'title'     => $menuDataService->getTitle(),
            'url'       => $menuDataService->getUrl(),
            'type'      => $menuDataService->getType(),
            'active'    => $menuDataService->getActive() ?? false,
            'sort'      => $menuDataService->getSort() ?? 0,
            'parent_id' => $menuDataService->getParentId(),
        ];
    }

    public function storeMenu(): Menu|false
    {
        try {
            DB::beginTransaction();
            $menu = Menu::query()->create($this->getMenuFormData());
            if ($menu) {
                $this->setMenu($menu);
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowById($menu->id);
        $relationsAfter = $this->getRelations($menu);
        $this->refreshRelations($relationsAfter);
        return $menu;
    }

    public function updateMenu(): Menu
    {
        $menu = $this->getMenu();
        $relationsBefore = $this->getRelations($menu);
        try {
            DB::beginTransaction();
            $menu->update($this->getMenuFormData());
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return $menu;
        }
        $this->refreshIndex();
        $this->refreshShowById($menu->id);
        $this->refreshRelations($relationsBefore);
        $menu = $menu->fresh();
        $relationsAfter = $this->getRelations($menu);
        $this->refreshRelations($relationsAfter);
        return $menu;
    }

    public function deleteMenu(): bool
    {
        $menu = $this->getMenu();
        $relationsBefore = $this->getRelations($menu);
        $idBefore = $menu->id;
        try {
            DB::beginTransaction();
            $menu->delete();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowById($idBefore);
        $this->refreshRelations($relationsBefore);
        return true;
    }

    public function getMainMenus(array $data): Collection
    {
        return Cache::remember($this->getIndexCacheKey($data), $this->getDefaultTtl(), function () use ($data) {
            return $this->loadMainMenus($data);
        });
    }

    protected function loadMainMenus(array $data): Collection
    {
        $types = $data['types'] ?? [];
        list($sort, $order) = $this->getDefaultSort();
        return Menu::query()->orderBy($sort, $order)->whereNull('parent_id')->where([
            $this->getIsActiveCondition(),
        ])->whereIn('type', $types)->get();
    }

    public function getCatalogMenus(): Collection
    {
        return Cache::remember($this->getCatalogCacheKey(), $this->getDefaultTtl(), function () {
            $categoryService = new CategoryService();
            return $categoryService->getSecondLevelCategories();
        });
    }

    public function getParent(Menu $menu): ?Menu
    {
        return Cache::remember(
            $this->getParentCacheKey($menu->id),
            $this->getDefaultTtl(),
            function () use ($menu) {
                return $menu->parent;
            }
        );
    }

    public function getActiveChildren(Menu $menu): Collection
    {
        return Cache::remember(
            $this->getChildrenCacheKey($menu->id),
            $this->getDefaultTtl(),
            function () use ($menu) {
                return $menu->activeChildren;
            }
        );
    }
}
