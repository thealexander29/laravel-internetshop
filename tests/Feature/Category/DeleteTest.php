<?php

namespace Tests\Feature\Category;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class DeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_category_can_be_deleted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($category->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_cannot_be_deleted_by_guest(): void
    {
        $category = Category::factory()->create();
        $response = $this->delete($this->getDeleteUri($category->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_category_cannot_be_deleted_by_user(): void
    {
        $category = Category::factory()->create();
        $response = $this->actingAsUser()->delete($this->getDeleteUri($category->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_category_with_relation_to_the_parent_cannot_be_deleted(): void
    {
        $category = Category::factory()->create();
        Category::factory()->create(['parent_id' => $category->id]);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($category->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 2);
    }

    public function test_a_category_with_relation_to_the_product_cannot_be_deleted(): void
    {
        $category = Category::factory()->create();
        Product::factory()->create(['category_id' => $category->id]);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($category->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount('products', 1);
    }

    public function test_a_category_with_relation_to_the_banner_cannot_be_deleted(): void
    {
        $category = Category::factory()->create();
        Banner::factory()->create(['category_id' => $category->id]);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($category->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount('banners', 1);
    }

    public function test_a_category_with_invalid_type_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri('test'));
        $response->assertNotFound();
    }

    public function test_a_category_with_invalid_value_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri(10));
        $response->assertNotFound();
    }

    public function test_a_category_index_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(3)->create(['active' => true]);
        Category::factory(3)->create(['parent_id' => 1, 'active' => true]);
        $indexCacheKey = $this->getIndexCacheKey();
        $this->assertFalse(Cache::has($indexCacheKey));
        $responseApi = $this->getJson($this->getApiIndexUri());
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($indexCacheKey));
        $category = Category::find(5);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($category->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($indexCacheKey));
    }

    public function test_a_category_catalog_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(3)->create(['active' => true]);
        Category::factory(3)->create(['parent_id' => 1, 'active' => true]);
        $catalogCacheKey = $this->getCatalogCacheKey();
        $this->assertFalse(Cache::has($catalogCacheKey));
        $responseApi = $this->postJson($this->getApiCatalogUri());
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($catalogCacheKey));
        $category = Category::find(5);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($category->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($catalogCacheKey));
    }

    public function test_a_category_show_by_id_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create(['active' => true]);
        $showByIdCacheKey = $this->getShowByIdCacheKey($category->id);
        $this->assertFalse(Cache::has($showByIdCacheKey));
        $data = [
            'category_id' => $category->id,
        ];
        $responseApi = $this->postJson($this->getApiProductFilterListUri(), $data);
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($showByIdCacheKey));
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($category->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($showByIdCacheKey));
    }

    public function test_a_category_show_by_code_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create(['active' => true]);
        $showByCodeCacheKey = $this->getShowByCodeCacheKey($category->code);
        $this->assertFalse(Cache::has($showByCodeCacheKey));
        $responseApi = $this->getJson($this->getApiShowUri($category->code));
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($showByCodeCacheKey));
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($category->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($showByCodeCacheKey));
    }

    public function test_a_category_relation_to_the_children_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        $parent = Category::factory()->create(['parent_id' => null]);
        $anotherParent = Category::factory()->create(['parent_id' => null]);
        Category::factory()->create(['parent_id' => $parent->id]);
        Category::factory()->create(['parent_id' => $anotherParent->id]);
        $category = Category::factory()->create([
            'parent_id' => $parent->id,
        ]);
        $parent->getActiveChildren();
        $anotherParent->getActiveChildren();
        $childrenCacheKey = $this->getChildrenCacheKey($parent->id);
        $anotherChildrenCacheKey = $this->getChildrenCacheKey($anotherParent->id);
        $this->assertTrue(Cache::has($childrenCacheKey));
        $this->assertTrue(Cache::has($anotherChildrenCacheKey));
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($category->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($childrenCacheKey));
        $this->assertTrue(Cache::has($anotherChildrenCacheKey));
    }
}
