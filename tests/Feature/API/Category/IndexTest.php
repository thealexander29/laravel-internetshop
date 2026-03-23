<?php

namespace Tests\Feature\API\Category;

use App\Models\Category;
use App\Services\Category\CategoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Mockery\MockInterface;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_category_index_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(10)->create(['active' => true]);
        $categories = Category::query()->orderBy('sort')->where('active', true)->get();
        $jsonCategories = $categories->map(fn ($category) => [
            'id'                   => $category->id,
            'title'                => $category->title,
            'code'                 => $category->code,
            'image_url'            => $category->imageUrl,
            'background_image_url' => $category->backgroundImageUrl,
            'active'               => $category->active,
            'parent'               => null,
            'children'             => [],
        ])->toArray();
        $response = $this->getJson($this->getIndexUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => $jsonCategories,
        ]);
    }

    public function test_a_category_index_with_empty_categories_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->getJson($this->getIndexUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => [],
        ]);
    }

    public function test_a_category_index_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(3)->create(['active' => true]);
        Category::factory(3)->create(['parent_id' => 1, 'active' => true]);
        Category::factory(3)->create(['parent_id' => 2, 'active' => true]);
        Category::factory(3)->create(['parent_id' => 4, 'active' => true]);
        $mainCategories = Category::query()
            ->orderBy('sort')
            ->where('active', true)
            ->whereNull('parent_id')
            ->get();
        $response = $this->getJson($this->getIndexUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonTreeCategories($mainCategories),
        ]);
    }

    public function test_a_category_index_with_sort_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create([
            'title'     => 'Test category',
            'parent_id' => null,
            'sort'      => 20,
            'active'    => true,
        ]);
        $category2 = Category::factory()->create([
            'title'     => 'Test category 2',
            'parent_id' => null,
            'sort'      => 30,
            'active'    => true,
        ]);
        $category3 = Category::factory()->create([
            'title'     => 'Test category 3',
            'parent_id' => null,
            'sort'      => 10,
            'active'    => true,
        ]);
        $response = $this->getJson($this->getIndexUri());
        $response->assertOk();
        $response->assertJson([
            'data' => [
                ['title' => $category3->title],
                ['title' => $category->title],
                ['title' => $category2->title],
            ],
        ]);
    }

    public function test_a_category_index_with_active_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create([
            'title'     => 'Test category',
            'parent_id' => null,
            'active'    => true,
        ]);
        $category2 = Category::factory()->create([
            'title'     => 'Test category 2',
            'parent_id' => null,
            'active'    => true,
        ]);
        $anotherCategory = Category::factory()->create([
            'title'     => 'Test another category',
            'parent_id' => null,
            'active'    => false,
        ]);
        $response = $this->getJson($this->getIndexUri());
        $response->assertOk();
        $response->assertJsonFragment(['title' => $category->title]);
        $response->assertJsonFragment(['title' => $category2->title]);
        $response->assertJsonMissing(['title' => $anotherCategory->title]);
    }

    public function test_a_category_index_can_be_cached(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(3)->create(['active' => true]);
        Category::factory(3)->create(['parent_id' => 1, 'active' => true]);
        $mainCategories = Category::query()
            ->orderBy('sort')
            ->where('active', true)
            ->whereNull('parent_id')
            ->get();
        $this->partialMock(CategoryService::class, function (MockInterface $mock) use ($mainCategories) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('loadMainCategories')->once()->andReturn($mainCategories);
        });
        $cacheKey = $this->getIndexCacheKey();
        $this->assertEmpty(Cache::get($cacheKey));
        $response = $this->getJson($this->getIndexUri());
        $response->assertOk();
        $this->assertEquals($mainCategories, Cache::get($cacheKey));
        $response2 = $this->getJson($this->getIndexUri());
        $response2->assertOk();
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($cacheKey));
    }
}
