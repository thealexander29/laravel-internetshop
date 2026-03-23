<?php

namespace Tests\Feature\API\Category;

use App\Models\Category;
use App\Services\Category\CategoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Mockery\MockInterface;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_category_show_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create(['active' => true]);
        $category = Category::query()->find(1);
        $jsonCategory = [
            'id'                   => $category->id,
            'title'                => $category->title,
            'code'                 => $category->code,
            'image_url'            => $category->imageUrl,
            'background_image_url' => $category->backgroundImageUrl,
            'active'               => $category->active,
            'parent'               => null,
            'children'             => [],
        ];
        $response = $this->getJson($this->getShowUri($category->code));
        $response->assertOk();
        $response->assertExactJson([
            'data' => $jsonCategory,
        ]);
    }

    public function test_a_category_show_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create(['active' => true]);
        Category::factory()->create(['parent_id' => 1, 'active' => true]);
        Category::factory()->create(['parent_id' => 2, 'active' => true]);
        $category = Category::query()->find(2);
        $response = $this->getJson($this->getShowUri($category->code));
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonTreeCategory($category),
        ]);
    }

    public function test_a_category_show_with_not_available_active_cannot_be_viewed(): void
    {
        $category = Category::factory()->create([
            'code'   => 'test_code',
            'active' => false,
        ]);
        $response = $this->getJson($this->getShowUri($category->code));
        $response->assertNotFound();
    }

    public function test_a_category_show_with_invalid_value_of_code_cannot_be_viewed(): void
    {
        Category::factory()->create([
            'code'   => 'test_code',
            'active' => true,
        ]);
        $response = $this->getJson($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_category_show_can_be_cached(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create(['active' => true]);
        Category::factory()->create(['parent_id' => 1, 'active' => true]);
        Category::factory()->create(['parent_id' => 2, 'active' => true]);
        $category = Category::query()->find(2);
        $this->partialMock(CategoryService::class, function (MockInterface $mock) use ($category) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('loadCategoryByCode')->once()->andReturn($category);
        });
        $cacheKey = $this->getShowCacheKey($category->code);
        $this->assertEmpty(Cache::get($cacheKey));
        $response = $this->getJson($this->getShowUri($category->code));
        $response->assertOk();
        $this->assertEquals($category, Cache::get($cacheKey));
        $response2 = $this->getJson($this->getShowUri($category->code));
        $response2->assertOk();
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($cacheKey));
    }
}
