<?php

namespace API\Menu;

use App\Models\Category;
use App\Models\Menu;
use App\Services\Category\CategoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Mockery\MockInterface;
use Tests\Feature\API\Menu\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_menu_catalog_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create(['active' => true]);
        $mainCategory = Category::find(1);
        $mainCategoryIds = [$mainCategory->id];
        Category::factory(10)->create(['active' => true]);
        $categories = Category::query()
            ->orderBy('sort')
            ->where('active', true)
            ->whereIn('parent_id', $mainCategoryIds)
            ->get();
        $jsonCategories = $categories->map(fn ($category) => [
            'id'       => $category->id,
            'title'    => $category->title,
            'url'      => $category->url,
            'code'     => $category->code,
            'type'     => Menu::TYPE_CATALOG,
            'active'   => $category->active,
            'entity'   => 'category',
            'parent'   => [
                'id'     => $mainCategory->id,
                'title'  => $mainCategory->title,
                'url'    => $mainCategory->url,
                'code'   => $mainCategory->code,
                'type'   => Menu::TYPE_CATALOG,
                'active' => $mainCategory->active,
                'entity' => 'category',
            ],
            'children' => [],
        ])->toArray();
        $response = $this->postJson($this->getCatalogUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => $jsonCategories,
        ]);
    }

    public function test_a_menu_catalog_with_empty_categories_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->postJson($this->getCatalogUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => [],
        ]);
    }

    public function test_a_menu_catalog_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $mainCategories = Category::factory(3)->create(['active' => true]);
        $mainCategoryIds = $mainCategories->pluck('id')->toArray();
        Category::factory(3)->create(['parent_id' => 1, 'active' => true]);
        Category::factory(3)->create(['parent_id' => 2, 'active' => true]);
        Category::factory(3)->create(['parent_id' => 4, 'active' => true]);
        $secondLevelCategories = Category::query()
            ->orderBy('sort')
            ->where('active', true)
            ->whereIn('parent_id', $mainCategoryIds)
            ->get();
        $response = $this->postJson($this->getCatalogUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonTreeCatalogs($secondLevelCategories),
        ]);
    }

    public function test_a_menu_catalog_with_sort_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $mainCategory = Category::factory()->create([
            'active' => true,
        ]);
        $category = Category::factory()->create([
            'title'     => 'Test category',
            'parent_id' => $mainCategory->id,
            'sort'      => 20,
            'active'    => true,
        ]);
        $category2 = Category::factory()->create([
            'title'     => 'Test category 2',
            'parent_id' => $mainCategory->id,
            'sort'      => 30,
            'active'    => true,
        ]);
        $category3 = Category::factory()->create([
            'title'     => 'Test category 3',
            'parent_id' => $mainCategory->id,
            'sort'      => 10,
            'active'    => true,
        ]);
        $response = $this->postJson($this->getCatalogUri());
        $response->assertOk();
        $response->assertJson([
            'data' => [
                ['title' => $category3->title],
                ['title' => $category->title],
                ['title' => $category2->title],
            ],
        ]);
    }

    public function test_a_menu_catalog_with_active_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $mainCategory = Category::factory()->create([
            'active' => true,
        ]);
        $category = Category::factory()->create([
            'title'     => 'Test category',
            'parent_id' => $mainCategory->id,
            'active'    => true,
        ]);
        $category2 = Category::factory()->create([
            'title'     => 'Test category 2',
            'parent_id' => $mainCategory->id,
            'active'    => true,
        ]);
        $anotherCategory = Category::factory()->create([
            'title'     => 'Test another category',
            'parent_id' => $mainCategory->id,
            'active'    => false,
        ]);
        $response = $this->postJson($this->getCatalogUri());
        $response->assertOk();
        $response->assertJsonFragment(['title' => $category->title]);
        $response->assertJsonFragment(['title' => $category2->title]);
        $response->assertJsonMissing(['title' => $anotherCategory->title]);
    }

    public function test_a_menu_catalog_can_be_cached(): void
    {
        $this->withoutExceptionHandling();
        $mainCategory = Category::factory()->create(['active' => true]);
        $mainCategoryIds = [$mainCategory->id];
        Category::factory(3)->create(['parent_id' => 1, 'active' => true]);
        $secondLevelCategories = Category::query()
            ->orderBy('sort')
            ->where('active', true)
            ->whereIn('parent_id', $mainCategoryIds)
            ->get();
        $this->partialMock(CategoryService::class, function (MockInterface $mock) use ($secondLevelCategories) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('loadCatalogMenus')->once()->andReturn($secondLevelCategories);
        });
        $cacheKey = $this->getCatalogCacheKey();
        $this->assertEmpty(Cache::get($cacheKey));
        $response = $this->postJson($this->getCatalogUri());
        $response->assertOk();
        $this->assertEquals($secondLevelCategories, Cache::get($cacheKey));
        $response2 = $this->postJson($this->getCatalogUri());
        $response2->assertOk();
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($cacheKey));
    }
}
