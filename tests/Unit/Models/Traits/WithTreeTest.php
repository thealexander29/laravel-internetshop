<?php

namespace Models\Traits;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class WithTreeTest extends TestCase
{
    use RefreshDatabase;

    private function getParentCacheKey(string $entity, int $id): string
    {
        return "{$entity}:parent:{$id}";
    }

    private function getChildrenCacheKey(string $entity, int $id): string
    {
        return "{$entity}:children:{$id}";
    }

    public function test_a_model_has_parent(): void
    {
        $createdParent = Category::factory()->create();
        $parent = Category::find($createdParent->id);
        $category = Category::factory()->create(['parent_id' => $parent->id]);
        $this->assertEquals($parent, $category->parent);
        $this->assertInstanceOf(Category::class, $category->parent);
    }

    public function test_a_model_can_get_parent(): void
    {
        $createdParent = Category::factory()->create();
        $parent = Category::find($createdParent->id);
        $category = Category::factory()->create(['parent_id' => $parent->id]);
        $this->assertEquals($parent, $category->getParent());
        $this->assertInstanceOf(Category::class, $category->getParent());
    }

    public function test_a_model_parent_can_be_cached(): void
    {
        $createdParent = Category::factory()->create();
        $parent = Category::find($createdParent->id);
        $category = Category::factory()->create(['parent_id' => $parent->id]);
        $cacheKey = $this->getParentCacheKey('category', $category->id);
        $this->assertEmpty(Cache::get($cacheKey));
        $category->getParent();
        $this->assertEquals($parent, Cache::get($cacheKey));
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($cacheKey));
    }

    public function test_a_model_has_children(): void
    {
        $category = Category::factory()->create();
        Category::factory(2)->create(['parent_id' => $category->id]);
        $children = Category::query()->where('parent_id', $category->id)->get();
        $this->assertEquals($children, $category->children);
        $this->assertInstanceOf(Collection::class, $category->children);
    }

    public function test_a_model_has_active_children(): void
    {
        $category = Category::factory()->create(['active' => true]);
        Category::factory(2)->create(['parent_id' => $category->id, 'active' => true]);
        Category::factory(2)->create(['parent_id' => $category->id, 'active' => false]);
        $activeChildren = Category::query()->orderBy('sort')->where([
            ['parent_id', $category->id],
            ['active', true],
        ])->get();
        $this->assertEquals($activeChildren, $category->activeChildren);
        $this->assertInstanceOf(Collection::class, $category->activeChildren);
    }

    public function test_a_model_can_get_active_children(): void
    {
        $category = Category::factory()->create(['active' => true]);
        Category::factory(2)->create(['parent_id' => $category->id, 'active' => true]);
        Category::factory(2)->create(['parent_id' => $category->id, 'active' => false]);
        $activeChildren = Category::query()->orderBy('sort')->where([
            ['parent_id', $category->id],
            ['active', true],
        ])->get();
        $this->assertEquals($activeChildren, $category->getActiveChildren());
        $this->assertInstanceOf(Collection::class, $category->getActiveChildren());
    }

    public function test_a_model_active_children_can_cached(): void
    {
        $category = Category::factory()->create(['active' => true]);
        Category::factory(2)->create(['parent_id' => $category->id, 'active' => true]);
        Category::factory(2)->create(['parent_id' => $category->id, 'active' => false]);
        $activeChildren = Category::query()->orderBy('sort')->where([
            ['parent_id', $category->id],
            ['active', true],
        ])->get();
        $cacheKey = $this->getChildrenCacheKey('category', $category->id);
        $this->assertEmpty(Cache::get($cacheKey));
        $category->getActiveChildren();
        $this->assertEquals($activeChildren, Cache::get($cacheKey));
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($cacheKey));
    }

    public function test_a_model_can_get_all_active_ids(): void
    {
        $category = Category::factory()->create(['active' => true]);
        Category::factory(2)->create(['parent_id' => $category->id, 'active' => true]);
        Category::factory(2)->create(['parent_id' => $category->id, 'active' => false]);
        $activeChildren = Category::query()->orderBy('sort')->where([
            ['parent_id', $category->id],
            ['active', true],
        ])->get();
        $allActiveIds = array_merge([$category->id], $activeChildren->pluck('id')->toArray());
        $this->assertEquals($allActiveIds, $category->getAllActiveIds());
    }
}
