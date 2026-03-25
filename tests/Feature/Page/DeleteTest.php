<?php

namespace Tests\Feature\Page;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class DeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_page_can_be_deleted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $page = Page::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($page->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_page_cannot_be_deleted_by_guest(): void
    {
        $page = Page::factory()->create();
        $response = $this->delete($this->getDeleteUri($page->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_page_cannot_be_deleted_by_user(): void
    {
        $page = Page::factory()->create();
        $response = $this->actingAsUser()->delete($this->getDeleteUri($page->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_page_with_relation_to_the_parent_cannot_be_deleted(): void
    {
        $page = Page::factory()->create();
        Page::factory()->create(['parent_id' => $page->id]);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($page->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 2);
    }

    public function test_a_page_with_invalid_type_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri('test'));
        $response->assertNotFound();
    }

    public function test_a_page_with_invalid_value_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri(10));
        $response->assertNotFound();
    }

    public function test_a_page_show_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        $page = Page::factory()->create();
        $showByCodeCacheKey = $this->getShowByCodeCacheKey($page->code);
        $this->assertFalse(Cache::has($showByCodeCacheKey));
        $responseApi = $this->getJson($this->getApiShowUri($page->code));
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($showByCodeCacheKey));
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($page->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($showByCodeCacheKey));
    }

    public function test_a_page_relation_to_the_children_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        $parent = Page::factory()->create(['parent_id' => null]);
        $anotherParent = Page::factory()->create(['parent_id' => null]);
        Page::factory()->create(['parent_id' => $parent->id]);
        Page::factory()->create(['parent_id' => $anotherParent->id]);
        $page = Page::factory()->create([
            'parent_id' => $parent->id,
        ]);
        $parent->getActiveChildren();
        $anotherParent->getActiveChildren();
        $childrenCacheKey = $this->getChildrenCacheKey($parent->id);
        $anotherChildrenCacheKey = $this->getChildrenCacheKey($anotherParent->id);
        $this->assertTrue(Cache::has($childrenCacheKey));
        $this->assertTrue(Cache::has($anotherChildrenCacheKey));
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($page->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($childrenCacheKey));
        $this->assertTrue(Cache::has($anotherChildrenCacheKey));
    }
}
