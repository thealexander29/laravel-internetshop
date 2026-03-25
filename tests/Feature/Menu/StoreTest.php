<?php

namespace Tests\Feature\Menu;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_menu_can_be_stored_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'title' => 'Test menu',
            'url'   => '/test_url',
            'type'  => 'test_type',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $menu = Menu::query()->first();
        $this->assertEquals($data['title'], $menu->title);
        $this->assertEquals($data['url'], $menu->url);
        $this->assertEquals($data['type'], $menu->type);
    }

    public function test_a_menu_cannot_be_stored_by_guest(): void
    {
        $data = [
            'title' => 'Test menu',
            'url'   => '/test_url',
            'type'  => 'test_type',
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_menu_cannot_be_stored_by_user(): void
    {
        $data = [
            'title' => 'Test menu',
            'url'   => '/test_url',
            'type'  => 'test_type',
        ];
        $response = $this->actingAsUser()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_menu_with_full_data_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        Menu::query()->create([
            'title' => 'Parent menu',
            'url'   => '/parent_url',
            'type'  => 'parent_type',
        ]);
        $data = [
            'title'     => 'Test menu',
            'url'       => '/test_url',
            'type'      => 'test_type',
            'active'    => true,
            'sort'      => 0,
            'parent_id' => 1,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 2);
        $menu = Menu::query()->find(2);
        $this->assertEquals($data['title'], $menu->title);
        $this->assertEquals($data['url'], $menu->url);
        $this->assertEquals($data['type'], $menu->type);
        $this->assertEquals($data['active'], $menu->active);
        $this->assertEquals($data['sort'], $menu->sort);
        $this->assertEquals($data['parent_id'], $menu->parent_id);
    }

    public function test_a_menu_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsAdmin()->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors(['title', 'url', 'type']);
        $response->assertInvalid('title');
        $response->assertInvalid('url');
        $response->assertInvalid('type');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_menu_with_empty_title_cannot_be_stored(): void
    {
        $data = [
            'title' => '',
            'url'   => '/test_url',
            'type'  => 'test_type',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_menu_with_invalid_type_of_title_cannot_be_stored(): void
    {
        $data = [
            'title' => 123,
            'url'   => '/test_url',
            'type'  => 'test_type',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_menu_with_empty_url_cannot_be_stored(): void
    {
        $data = [
            'title' => 'Test menu',
            'url'   => '',
            'type'  => 'test_type',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('url');
        $response->assertInvalid('url');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_menu_with_invalid_type_of_url_cannot_be_stored(): void
    {
        $data = [
            'title' => 'Test menu',
            'url'   => 123,
            'type'  => 'test_type',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('url');
        $response->assertInvalid('url');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_menu_with_empty_type_cannot_be_stored(): void
    {
        $data = [
            'title' => 'Test menu',
            'url'   => '/test_url',
            'type'  => '',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('type');
        $response->assertInvalid('type');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_menu_with_invalid_type_of_type_cannot_be_stored(): void
    {
        $data = [
            'title' => 'Test menu',
            'url'   => '/test_url',
            'type'  => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('type');
        $response->assertInvalid('type');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_menu_with_invalid_type_of_active_cannot_be_stored(): void
    {
        $data = [
            'title'  => 'Test menu',
            'url'    => '/test_url',
            'type'   => 'test_type',
            'active' => 'test_active',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('active');
        $response->assertInvalid('active');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_menu_with_invalid_type_of_sort_cannot_be_stored(): void
    {
        $data = [
            'title' => 'Test menu',
            'url'   => '/test_url',
            'type'  => 'test_type',
            'sort'  => 'test_sort',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('sort');
        $response->assertInvalid('sort');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_menu_with_invalid_type_of_parent_id_cannot_be_stored(): void
    {
        $data = [
            'title'     => 'Test menu',
            'url'       => '/test_url',
            'type'      => 'test_type',
            'parent_id' => 'test_parent_id',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_menu_with_invalid_value_of_parent_id_cannot_be_stored(): void
    {
        $data = [
            'title'     => 'Test menu',
            'url'       => '/test_url',
            'type'      => 'test_type',
            'parent_id' => 10,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_menu_index_can_be_refreshed_after_store(): void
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
        $data = [
            'title' => 'Test menu',
            'url'   => '/test_url',
            'type'  => 'test_type',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($indexCacheKey));
    }

    public function test_a_menu_relation_to_the_children_can_be_refreshed_after_store(): void
    {
        $this->withoutExceptionHandling();
        $parent = Menu::factory()->create(['parent_id' => null]);
        $anotherParent = Menu::factory()->create(['parent_id' => null]);
        Menu::factory()->create(['parent_id' => $parent->id]);
        Menu::factory()->create(['parent_id' => $anotherParent->id]);
        $parent->getActiveChildren();
        $anotherParent->getActiveChildren();
        $childrenCacheKey = $this->getChildrenCacheKey($parent->id);
        $anotherChildrenCacheKey = $this->getChildrenCacheKey($anotherParent->id);
        $this->assertTrue(Cache::has($childrenCacheKey));
        $this->assertTrue(Cache::has($anotherChildrenCacheKey));
        $data = [
            'title'     => 'Test menu',
            'url'       => '/test_url',
            'type'      => 'test_type',
            'parent_id' => $parent->id,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($childrenCacheKey));
        $this->assertTrue(Cache::has($anotherChildrenCacheKey));
    }
}
