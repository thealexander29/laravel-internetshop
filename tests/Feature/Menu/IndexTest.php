<?php

namespace Tests\Feature\Menu;

use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_menu_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $menus = Menu::factory(10)->create();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('menu.index');
        $response->assertSeeText('Меню');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText($menus->pluck('id')->toArray());
        $response->assertSeeText($menus->pluck('title')->toArray());
        $response->assertSeeText($menus->pluck('url')->toArray());
        $response->assertSeeText($menus->pluck('type')->toArray());
        $response->assertSeeText($menus->pluck('activeTitle')->toArray());
        $response->assertSeeText($menus->pluck('sort')->toArray());
        $response->assertSeeText($menus->pluck('parent_id')->toArray());
        $response->assertSeeText($menus->pluck('created_at')->toArray());
        $response->assertSeeText($menus->pluck('updated_at')->toArray());
    }

    public function test_a_menu_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_menu_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_menu_index_with_empty_menus_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('menu.index');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText('Результаты не найдены');
    }

    public function test_a_menu_index_with_full_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Menu::query()->create([
            'title' => 'Parent menu',
            'url'   => '/parent_url',
            'type'  => 'parent_type',
        ]);
        Menu::factory(20)->create([
            'parent_id' => 1,
        ]);
        $page = 1;
        $perPage = 1;
        $sort = 'title';
        $order = 'asc';
        $menu = Menu::query()->find(5);
        $createdDate = date('Y-m-d', $menu->created_at->timestamp);
        $updatedDate = date('Y-m-d', $menu->updated_at->timestamp);
        $data = [
            'page'       => $page,
            'per_page'   => $perPage,
            'sort'       => $sort,
            'order'      => $order,
            'id'         => $menu->id,
            'title'      => $menu->title,
            'url'        => $menu->url,
            'types'      => [$menu->type],
            'active'     => $menu->active,
            'sorts'      => [$menu->sort, $menu->sort],
            'parents'    => [$menu->parent_id],
            'created_at' => [$createdDate, $createdDate],
            'updated_at' => [$updatedDate, $updatedDate],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('menu.index');
        $response->assertSeeText('Меню');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $filter = Menu::getFilter($data);
        $menus = Menu::query()->orderBy($sort, $order)->filter($filter)->paginate($perPage, page: $page);
        $this->assertEquals($menus->pluck('id')->toArray(), [$menu->id]);
        $response->assertSeeText($menus->pluck('id')->toArray());
        $response->assertSeeText($menus->pluck('title')->toArray());
        $response->assertSeeText($menus->pluck('url')->toArray());
        $response->assertSeeText($menus->pluck('type')->toArray());
        $response->assertSeeText($menus->pluck('activeTitle')->toArray());
        $response->assertSeeText($menus->pluck('sort')->toArray());
        $response->assertSeeText($menus->pluck('parent_id')->toArray());
        $response->assertSeeText($menus->pluck('created_at')->toArray());
        $response->assertSeeText($menus->pluck('updated_at')->toArray());
    }

    public function test_a_menu_index_with_page_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Menu::factory(20)->create();
        $page = 2;
        $perPage = 5;
        $sort = 'id';
        $order = 'desc';
        $data = [
            'page'     => $page,
            'per_page' => $perPage,
            'sort'     => $sort,
            'order'    => $order,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('menu.index');
        $response->assertSeeText('Меню');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $menus = Menu::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeText($menus->pluck('id')->toArray());
        $response->assertSeeText($menus->pluck('title')->toArray());
    }

    public function test_a_menu_index_with_invalid_types_of_page_data_cannot_be_viewed(): void
    {
        Menu::factory(20)->create();
        $data = [
            'page'     => 'test',
            'per_page' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_menu_index_with_invalid_values_of_page_data_cannot_be_viewed(): void
    {
        Menu::factory(20)->create();
        $data = [
            'page'     => -1,
            'per_page' => -1,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_menu_index_with_sort_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Menu::factory(20)->create();
        $page = 1;
        $perPage = 10;
        $sort = 'title';
        $order = 'asc';
        $data = [
            'page'     => $page,
            'per_page' => $perPage,
            'sort'     => $sort,
            'order'    => $order,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('menu.index');
        $response->assertSeeText('Меню');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $menus = Menu::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeTextInOrder($menus->pluck('id')->toArray());
        $response->assertSeeTextInOrder($menus->pluck('title')->toArray());
    }

    public function test_a_menu_index_with_invalid_types_of_sort_data_cannot_be_viewed(): void
    {
        Menu::factory(20)->create();
        $data = [
            'sort'  => 123,
            'order' => 123,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_menu_index_with_invalid_values_of_sort_data_cannot_be_viewed(): void
    {
        Menu::factory(20)->create();
        $data = [
            'sort'  => 'test',
            'order' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_menu_index_with_id_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $menu = Menu::factory()->create();
        $anotherMenu = Menu::factory()->create();
        $this->assertNotEquals($menu->id, $anotherMenu->id);
        $data = [
            'id' => $menu->id,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('menu.index');
        $response->assertSeeText('Меню');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$menu->id}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMenu->id}\"");
    }

    public function test_a_menu_index_with_invalid_types_of_id_cannot_be_viewed(): void
    {
        $data = [
            'id' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_menu_index_with_title_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $menu = Menu::factory()->create(['title' => 'Test menu']);
        $menu2 = Menu::factory()->create(['title' => 'Test menu 2']);
        $anotherMenu = Menu::factory()->create(['title' => 'Test another menu']);
        $this->assertNotEquals($menu->title, $anotherMenu->title);
        $data = [
            'title' => $menu->title,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('menu.index');
        $response->assertSeeText('Меню');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$menu->id}\"");
        $response->assertSeeHtml("data-title=\"{$menu->title}\"");
        $response->assertSeeHtml("data-id=\"{$menu2->id}\"");
        $response->assertSeeHtml("data-title=\"{$menu2->title}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMenu->id}\"");
        $response->assertDontSeeHtml("data-title=\"{$anotherMenu->title}\"");
    }

    public function test_a_menu_index_with_invalid_types_of_title_cannot_be_viewed(): void
    {
        $data = [
            'title' => ['test'],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_menu_index_with_url_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $menu = Menu::factory()->create(['url' => 'test_menu']);
        $anotherMenu = Menu::factory()->create(['url' => 'test_another_menu']);
        $this->assertNotEquals($menu->url, $anotherMenu->url);
        $data = [
            'url' => $menu->url,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('menu.index');
        $response->assertSeeText('Меню');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$menu->id}\"");
        $response->assertSeeHtml("data-url=\"{$menu->url}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMenu->id}\"");
        $response->assertDontSeeHtml("data-url=\"{$anotherMenu->url}\"");
    }

    public function test_a_menu_index_with_invalid_types_of_url_cannot_be_viewed(): void
    {
        $data = [
            'url' => ['test'],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_menu_index_with_types_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $menu = Menu::factory()->create(['type' => 'catalog']);
        $menu2 = Menu::factory()->create(['type' => 'header']);
        $anotherMenu = Menu::factory()->create(['type' => 'footer_information']);
        $this->assertNotEquals($menu->type, $anotherMenu->type);
        $this->assertNotEquals($menu2->type, $anotherMenu->type);
        $data = [
            'types' => [$menu->type, $menu2->type],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('menu.index');
        $response->assertSeeText('Меню');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$menu->id}\"");
        $response->assertSeeHtml("data-type=\"{$menu->type}\"");
        $response->assertSeeHtml("data-id=\"{$menu2->id}\"");
        $response->assertSeeHtml("data-type=\"{$menu2->type}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMenu->id}\"");
        $response->assertDontSeeHtml("data-type=\"{$anotherMenu->type}\"");
    }

    public function test_a_menu_index_with_invalid_types_of_types_cannot_be_viewed(): void
    {
        $data = [
            'types' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_menu_index_with_active_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $menu = Menu::factory()->create(['active' => true]);
        $anotherMenu = Menu::factory()->create(['active' => false]);
        $this->assertNotEquals($menu->active, $anotherMenu->active);
        $data = [
            'active' => $menu->active,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('menu.index');
        $response->assertSeeText('Меню');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$menu->id}\"");
        $response->assertSeeHtml("data-activeTitle=\"{$menu->activeTitle}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMenu->id}\"");
        $response->assertDontSeeHtml("data-activeTitle=\"{$anotherMenu->activeTitle}\"");
    }

    public function test_a_menu_index_with_invalid_types_of_active_cannot_be_viewed(): void
    {
        $data = [
            'active' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_menu_index_with_sorts_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherMenuMin = Menu::factory()->create(['sort' => -100]);
        $menuFrom = Menu::factory()->create(['sort' => -50]);
        $menuBetween = Menu::factory()->create(['sort' => 10]);
        $menuTo = Menu::factory()->create(['sort' => 50]);
        $anotherMenuMax = Menu::factory()->create(['sort' => 100]);
        $data = [
            'sorts' => [$menuFrom->sort, $menuTo->sort],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('menu.index');
        $response->assertSeeText('Меню');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$menuFrom->id}\"");
        $response->assertSeeHtml("data-sort=\"{$menuFrom->sort}\"");
        $response->assertSeeHtml("data-id=\"{$menuBetween->id}\"");
        $response->assertSeeHtml("data-sort=\"{$menuBetween->sort}\"");
        $response->assertSeeHtml("data-id=\"{$menuTo->id}\"");
        $response->assertSeeHtml("data-sort=\"{$menuTo->sort}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMenuMin->id}\"");
        $response->assertDontSeeHtml("data-sort=\"{$anotherMenuMin->sort}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMenuMax->id}\"");
        $response->assertDontSeeHtml("data-sort=\"{$anotherMenuMax->sort}\"");
    }

    public function test_a_menu_index_with_invalid_types_of_sorts_cannot_be_viewed(): void
    {
        $data = [
            'sorts' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_menu_index_with_parents_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Menu::query()->create([
            'title' => 'Parent menu',
            'url'   => '/parent_url',
            'type'  => 'parent_type',
        ]);
        $menu = Menu::factory()->create(['title' => 'Test menu', 'parent_id' => 1]);
        $menu2 = Menu::factory()->create(['title' => 'Test menu 2', 'parent_id' => 2]);
        $anotherMenu = Menu::factory()->create(['title' => 'Test another menu', 'parent_id' => 3]);
        $this->assertNotEquals($menu->parent_id, $anotherMenu->parent_id);
        $this->assertNotEquals($menu2->parent_id, $anotherMenu->parent_id);
        $data = [
            'parents' => [$menu->parent_id, $menu2->parent_id],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('menu.index');
        $response->assertSeeText('Меню');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$menu->id}\"");
        $response->assertSeeHtml("data-parent=\"{$menu->parent->title}\"");
        $response->assertSeeHtml("data-id=\"{$menu2->id}\"");
        $response->assertSeeHtml("data-parent=\"{$menu2->parent->title}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMenu->id}\"");
        $response->assertDontSeeHtml("data-parent=\"{$anotherMenu->parent->title}\"");
    }

    public function test_a_menu_index_with_invalid_types_of_parents_cannot_be_viewed(): void
    {
        $data = [
            'parents' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_menu_index_with_created_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherMenuMin = Menu::factory()->create(['created_at' => '2025-01-01 12:00:00']);
        $menuFrom = Menu::factory()->create(['created_at' => '2025-02-01 12:00:00']);
        $menuBetween = Menu::factory()->create(['created_at' => '2025-03-01 12:00:00']);
        $menuTo = Menu::factory()->create(['created_at' => '2025-04-01 12:00:00']);
        $anotherMenuMax = Menu::factory()->create(['created_at' => '2025-05-01 12:00:00']);
        $createdDateFrom = date('Y-m-d', $menuFrom->created_at->timestamp);
        $createdDateTo = date('Y-m-d', $menuTo->created_at->timestamp);
        $data = [
            'created_at' => [$createdDateFrom, $createdDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('menu.index');
        $response->assertSeeText('Меню');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$menuFrom->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$menuFrom->created_at}\"");
        $response->assertSeeHtml("data-id=\"{$menuBetween->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$menuBetween->created_at}\"");
        $response->assertSeeHtml("data-id=\"{$menuTo->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$menuTo->created_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMenuMin->id}\"");
        $response->assertDontSeeHtml("data-created_at=\"{$anotherMenuMin->created_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMenuMax->id}\"");
        $response->assertDontSeeHtml("data-created_at=\"{$anotherMenuMax->created_at}\"");
    }

    public function test_a_menu_index_with_invalid_types_of_created_at_cannot_be_viewed(): void
    {
        $data = [
            'created_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_menu_index_with_updated_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherMenuMin = Menu::factory()->create(['updated_at' => '2025-01-01 12:00:00']);
        $menuFrom = Menu::factory()->create(['updated_at' => '2025-02-01 12:00:00']);
        $menuBetween = Menu::factory()->create(['updated_at' => '2025-03-01 12:00:00']);
        $menuTo = Menu::factory()->create(['updated_at' => '2025-04-01 12:00:00']);
        $anotherMenuMax = Menu::factory()->create(['updated_at' => '2025-05-01 12:00:00']);
        $updatedDateFrom = date('Y-m-d', $menuFrom->updated_at->timestamp);
        $updatedDateTo = date('Y-m-d', $menuTo->updated_at->timestamp);
        $data = [
            'updated_at' => [$updatedDateFrom, $updatedDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('menu.index');
        $response->assertSeeText('Меню');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$menuFrom->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$menuFrom->updated_at}\"");
        $response->assertSeeHtml("data-id=\"{$menuBetween->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$menuBetween->updated_at}\"");
        $response->assertSeeHtml("data-id=\"{$menuTo->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$menuTo->updated_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMenuMin->id}\"");
        $response->assertDontSeeHtml("data-updated_at=\"{$anotherMenuMin->updated_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMenuMax->id}\"");
        $response->assertDontSeeHtml("data-updated_at=\"{$anotherMenuMax->updated_at}\"");
    }

    public function test_a_menu_index_with_invalid_types_of_updated_at_cannot_be_viewed(): void
    {
        $data = [
            'updated_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }
}
