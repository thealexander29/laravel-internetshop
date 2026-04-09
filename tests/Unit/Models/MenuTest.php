<?php

namespace Tests\Unit\Models;

use App\Http\Filters\MenuFilter;
use App\Models\Menu;
use App\Services\Menu\MenuService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_menu_is_model(): void
    {
        $menu = Menu::factory()->create();
        $this->assertInstanceOf(Menu::class, $menu);
    }

    public function test_a_menu_can_get_service(): void
    {
        $menu = Menu::factory()->create();
        $menuService = $menu->getService();
        $this->assertInstanceOf(MenuService::class, $menuService);
    }

    public function test_a_menu_can_get_empty_service(): void
    {
        $menu = Menu::factory()->create();
        $menuService = $menu->getEmptyService();
        $this->assertInstanceOf(MenuService::class, $menuService);
    }

    public function test_a_model_menu_can_get_filter(): void
    {
        $menuFilter = Menu::getFilter([
            'page'     => 1,
            'per_page' => 10,
            'sort'     => 'id',
            'order'    => 'desc',
        ]);
        $this->assertInstanceOf(MenuFilter::class, $menuFilter);
    }

    public function test_a_model_menu_can_get_types(): void
    {
        $roles = [
            Menu::TYPE_CATALOG            => Menu::TYPE_CATALOG,
            Menu::TYPE_HEADER             => Menu::TYPE_HEADER,
            Menu::TYPE_FOOTER_USEFUL      => Menu::TYPE_FOOTER_USEFUL,
            Menu::TYPE_FOOTER_INFORMATION => Menu::TYPE_FOOTER_INFORMATION,
        ];
        $this->assertEquals($roles, Menu::getTypes());
    }
}
