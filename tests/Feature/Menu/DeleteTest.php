<?php

namespace Tests\Feature\Menu;

use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class DeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_menu_can_be_deleted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $menu = Menu::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($menu->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_menu_cannot_be_deleted_by_guest(): void
    {
        $menu = Menu::factory()->create();
        $response = $this->delete($this->getDeleteUri($menu->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_menu_cannot_be_deleted_by_user(): void
    {
        $menu = Menu::factory()->create();
        $response = $this->actingAsUser()->delete($this->getDeleteUri($menu->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_menu_with_relation_to_the_parent_cannot_be_deleted(): void
    {
        $menu = Menu::factory()->create();
        Menu::factory()->create(['parent_id' => $menu->id]);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($menu->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 2);
    }

    public function test_a_menu_with_invalid_type_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri('test'));
        $response->assertNotFound();
    }

    public function test_a_menu_with_invalid_value_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri(10));
        $response->assertNotFound();
    }

    public function test_a_menu_index_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        Menu::factory(3)->create(['type' => 'header', 'active' => true]);
        Menu::factory(3)->create(['type' => 'header', 'parent_id' => 1, 'active' => true]);
        $dataApi = [
            'types' => ['header'],
        ];
        $indexCacheKey = $this->getIndexCacheKey($dataApi);
        $this->assertFalse(Cache::has($indexCacheKey));
        $responseApi = $this->postJson($this->getApiIndexUri(), $dataApi);
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($indexCacheKey));
        $menu = Menu::find(5);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($menu->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($indexCacheKey));
    }

    public function test_a_menu_relation_to_the_children_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        $parent = Menu::factory()->create(['parent_id' => null]);
        $anotherParent = Menu::factory()->create(['parent_id' => null]);
        Menu::factory()->create(['parent_id' => $parent->id]);
        Menu::factory()->create(['parent_id' => $anotherParent->id]);
        $menu = Menu::factory()->create([
            'parent_id' => $parent->id,
        ]);
        $parent->getActiveChildren();
        $anotherParent->getActiveChildren();
        $childrenCacheKey = $this->getChildrenCacheKey($parent->id);
        $anotherChildrenCacheKey = $this->getChildrenCacheKey($anotherParent->id);
        $this->assertTrue(Cache::has($childrenCacheKey));
        $this->assertTrue(Cache::has($anotherChildrenCacheKey));
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($menu->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($childrenCacheKey));
        $this->assertTrue(Cache::has($anotherChildrenCacheKey));
    }
}
