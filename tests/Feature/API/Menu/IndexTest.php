<?php

namespace Tests\Feature\API\Menu;

use App\Models\Menu;
use App\Services\Menu\MenuService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Mockery\MockInterface;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_menu_index_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Menu::factory(10)->create(['active' => true]);
        $menus = Menu::query()->orderBy('sort')->where('active', true)->get();
        $jsonMenus = $menus->map(fn ($menu) => [
            'id'       => $menu->id,
            'title'    => $menu->title,
            'url'      => $menu->url,
            'code'     => $menu->code,
            'type'     => $menu->type,
            'active'   => $menu->active,
            'entity'   => 'menu',
            'parent'   => null,
            'children' => [],
        ])->toArray();
        $data = [
            'types' => $menus->unique('type')->pluck('type')->toArray(),
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $jsonMenus,
        ]);
    }

    public function test_a_menu_index_with_empty_menus_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'types' => ['test_type'],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => [],
        ]);
    }

    public function test_a_menu_index_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Menu::factory(3)->create(['active' => true]);
        Menu::factory(3)->create(['parent_id' => 1, 'active' => true]);
        Menu::factory(3)->create(['parent_id' => 2, 'active' => true]);
        Menu::factory(3)->create(['parent_id' => 4, 'active' => true]);
        $menus = Menu::query()->orderBy('sort')->where('active', true)->get();
        $mainMenus = Menu::query()
            ->orderBy('sort')
            ->where('active', true)
            ->whereNull('parent_id')
            ->get();
        $data = [
            'types' => $menus->unique('type')->pluck('type')->toArray(),
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonTreeMenus($mainMenus),
        ]);
    }

    public function test_a_menu_index_with_empty_data_cannot_be_viewed(): void
    {
        $response = $this->postJson($this->getIndexUri());
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'types',
        ]);
    }

    public function test_a_menu_index_with_types_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $menu1 = Menu::factory()->create([
            'title'     => 'Test menu',
            'type'      => 'header',
            'parent_id' => null,
            'active'    => true,
        ]);
        $menu2 = Menu::factory()->create([
            'title'     => 'Test menu 2',
            'type'      => 'footer_useful',
            'parent_id' => null,
            'active'    => true,
        ]);
        $anotherMenu = Menu::factory()->create([
            'title'     => 'Test another menu',
            'type'      => 'footer_information',
            'parent_id' => null,
            'active'    => true,
        ]);
        $this->assertNotEquals($menu1->type, $anotherMenu->type);
        $this->assertNotEquals($menu2->type, $anotherMenu->type);
        $data = [
            'types' => [$menu1->type, $menu2->type],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['title' => $menu1->title]);
        $response->assertJsonFragment(['title' => $menu2->title]);
        $response->assertJsonMissing(['title' => $anotherMenu->title]);
    }

    public function test_a_menu_index_with_empty_types_cannot_be_viewed(): void
    {
        $data = [
            'types' => '',
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('types');
    }

    public function test_a_menu_index_with_invalid_type_of_types_cannot_be_viewed(): void
    {
        $data = [
            'types' => 'test_types',
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('types');
    }

    public function test_a_menu_index_with_sort_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $menu = Menu::factory()->create([
            'title'     => 'Test menu',
            'parent_id' => null,
            'sort'      => 20,
            'active'    => true,
        ]);
        $menu2 = Menu::factory()->create([
            'title'     => 'Test menu 2',
            'parent_id' => null,
            'sort'      => 30,
            'active'    => true,
        ]);
        $menu3 = Menu::factory()->create([
            'title'     => 'Test menu 3',
            'parent_id' => null,
            'sort'      => 10,
            'active'    => true,
        ]);
        $data = [
            'types' => [$menu->type, $menu2->type, $menu3->type],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJson([
            'data' => [
                ['title' => $menu3->title],
                ['title' => $menu->title],
                ['title' => $menu2->title],
            ],
        ]);
    }

    public function test_a_menu_index_with_active_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $menu = Menu::factory()->create([
            'title'     => 'Test menu',
            'parent_id' => null,
            'active'    => true,
        ]);
        $menu2 = Menu::factory()->create([
            'title'     => 'Test menu 2',
            'parent_id' => null,
            'active'    => true,
        ]);
        $anotherMenu = Menu::factory()->create([
            'title'     => 'Test another menu',
            'parent_id' => null,
            'active'    => false,
        ]);
        $data = [
            'types' => [$menu->type, $menu2->type, $anotherMenu->type],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['title' => $menu->title]);
        $response->assertJsonFragment(['title' => $menu2->title]);
        $response->assertJsonMissing(['title' => $anotherMenu->title]);
    }

    public function test_a_menu_index_can_be_cached(): void
    {
        $this->withoutExceptionHandling();
        Menu::factory(3)->create(['type' => 'header', 'active' => true]);
        Menu::factory(3)->create(['type' => 'header', 'parent_id' => 1, 'active' => true]);
        $types = ['header'];
        $mainMenus = Menu::query()
            ->orderBy('sort')
            ->where('active', true)
            ->whereNull('parent_id')
            ->whereIn('type', $types)
            ->get();
        $data = [
            'types' => $types,
        ];
        $this->partialMock(MenuService::class, function (MockInterface $mock) use ($mainMenus) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('loadMainMenus')->once()->andReturn($mainMenus);
        });
        $keysCacheKey = $this->getKeysCacheKey();
        $indexCacheKey = $this->getIndexCacheKey($data);
        $this->assertEmpty(Cache::get($keysCacheKey));
        $this->assertEmpty(Cache::get($indexCacheKey));
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $this->assertNotEmpty(Cache::get($keysCacheKey));
        $this->assertEquals($mainMenus, Cache::get($indexCacheKey));
        $response2 = $this->postJson($this->getIndexUri(), $data);
        $response2->assertOk();
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($keysCacheKey));
        $this->assertEmpty(Cache::get($indexCacheKey));
    }
}
