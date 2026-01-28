<?php

namespace App\Models;

use App\Http\Filters\MenuFilter;
use App\Models\Traits\WithActive;
use App\Models\Traits\WithFilterData;
use App\Models\Traits\WithTree;
use App\Services\Menu\MenuService;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use WithActive;
    use WithFilterData;
    use WithTree;

    const TYPE_CATALOG = 'catalog';
    const TYPE_HEADER = 'header';
    const TYPE_FOOTER_USEFUL = 'footer_useful';
    const TYPE_FOOTER_INFORMATION = 'footer_information';

    protected $table = 'menus';
    protected $guarded = false;
    private ?MenuService $menuService = null;

    public function initMenuService(): void
    {
        $this->menuService = new MenuService($this);
    }

    public function getMenuService(): MenuService
    {
        if ($this->menuService === null) {
            $this->initMenuService();
        }
        return $this->menuService;
    }

    public static function getFilter(array $data): MenuFilter
    {
        return app()->make(MenuFilter::class, ['queryParams' => array_filter($data)]);
    }

    public static function getTypes(): array
    {
        return [
            self::TYPE_CATALOG            => self::TYPE_CATALOG,
            self::TYPE_HEADER             => self::TYPE_HEADER,
            self::TYPE_FOOTER_USEFUL      => self::TYPE_FOOTER_USEFUL,
            self::TYPE_FOOTER_INFORMATION => self::TYPE_FOOTER_INFORMATION,
        ];
    }
}
