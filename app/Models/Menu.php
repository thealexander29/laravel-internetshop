<?php

namespace App\Models;

use App\Http\Filters\MenuFilter;
use App\Models\Traits\WithActive;
use App\Models\Traits\WithFilterData;
use App\Models\Traits\WithTree;
use App\Services\Menu\MenuService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;
    use WithActive;
    use WithFilterData;
    use WithTree;

    private const ENTITY_NAME = 'menu';
    private const AVAILABLE_SORTS = [
        'id',
        'title',
        'url',
        'type',
        'active',
        'sort',
        'parent_id',
        'created_at',
        'updated_at',
    ];
    public const TYPE_CATALOG = 'catalog';
    public const TYPE_HEADER = 'header';
    public const TYPE_FOOTER_USEFUL = 'footer_useful';
    public const TYPE_FOOTER_INFORMATION = 'footer_information';

    protected $table = 'menus';
    protected $guarded = false;
    private ?MenuService $menuService = null;
    private ?MenuService $emptyMenuService = null;

    private function initService(): void
    {
        $this->menuService = new MenuService($this);
    }

    public function getService(): MenuService
    {
        if ($this->menuService === null) {
            $this->initService();
        }
        return $this->menuService;
    }

    private function initEmptyService(): void
    {
        $this->emptyMenuService = new MenuService();
    }

    public function getEmptyService(): MenuService
    {
        if ($this->emptyMenuService === null) {
            $this->initEmptyService();
        }
        return $this->emptyMenuService;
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
