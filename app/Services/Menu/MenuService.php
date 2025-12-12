<?php

namespace App\Services\Menu;

use App\Http\Resources\Category\TreeCategoryResource;
use App\Models\Category;
use App\Models\Menu;
use App\Services\BaseService;
use App\Services\Category\CategoryService;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class MenuService extends BaseService implements MenuServiceInterface
{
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
        return $menu;
    }

    public function updateMenu(): Menu
    {
        $menu = $this->getMenu();
        try {
            DB::beginTransaction();
            $menu->update($this->getMenuFormData());
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return $menu;
        }
        return $menu;
    }

    public function deleteMenu(): bool
    {
        $menu = $this->getMenu();
        try {
            DB::beginTransaction();
            $menu->delete();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return true;
    }

    public function getMainMenus(array $data): Collection
    {
        $types = $data['types'] ?? [];
        list($sort, $order) = $this->getDefaultSort();
        $menus = Menu::query()->orderBy($sort, $order)->whereNull('parent_id')->where([
            self::getIsActiveCondition(),
        ])->whereIn('type', $types)->get();
        if (in_array(Menu::TYPE_CATALOG, $types, true)) {
            return $menus->merge($this->getCatalogMenus());
        }
        return $menus;
    }

    private function getCatalogMenus(): Collection
    {
        $categoryService = new CategoryService();
        return $categoryService->getSecondLevelCategories();
    }
}
