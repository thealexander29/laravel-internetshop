<?php

namespace Tests\Unit\Models;

use App\Models\Group;
use App\Models\Product;
use App\Services\Group\GroupService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class GroupTest extends TestCase
{
    use RefreshDatabase;

    private function getProductsCacheKey(int $id): string
    {
        return "group:products:{$id}";
    }

    public function test_a_group_is_model(): void
    {
        $group = Group::factory()->create();
        $this->assertInstanceOf(Group::class, $group);
    }

    public function test_a_group_can_get_service(): void
    {
        $group = Group::factory()->create();
        $groupService = $group->getService();
        $this->assertInstanceOf(GroupService::class, $groupService);
    }

    public function test_a_group_can_get_empty_service(): void
    {
        $group = Group::factory()->create();
        $groupService = $group->getEmptyService();
        $this->assertInstanceOf(GroupService::class, $groupService);
    }

    public function test_a_group_has_products(): void
    {
        $group = Group::factory()->create();
        Product::factory(2)->create(['group_id' => $group->id]);
        $products = Product::query()->where('group_id', $group->id)->get();
        $this->assertEquals($products, $group->products);
        $this->assertInstanceOf(Collection::class, $group->products);
    }

    public function test_a_group_has_active_products(): void
    {
        $group = Group::factory()->create();
        Product::factory(2)->create(['group_id' => $group->id, 'active' => true]);
        Product::factory(2)->create(['group_id' => $group->id, 'active' => false]);
        $activeProducts = Product::query()->where([
            ['group_id', $group->id],
            ['active', true],
        ])->get();
        $this->assertEquals($activeProducts, $group->activeProducts);
        $this->assertInstanceOf(Collection::class, $group->activeProducts);
    }

    public function test_a_group_can_get_active_products(): void
    {
        $group = Group::factory()->create();
        Product::factory(2)->create(['group_id' => $group->id, 'active' => true]);
        Product::factory(2)->create(['group_id' => $group->id, 'active' => false]);
        $activeProducts = Product::query()->where([
            ['group_id', $group->id],
            ['active', true],
        ])->get();
        $this->assertEquals($activeProducts, $group->getActiveProducts());
        $this->assertInstanceOf(Collection::class, $group->getActiveProducts());
    }

    public function test_a_group_active_products_can_be_cached(): void
    {
        $group = Group::factory()->create();
        Product::factory(2)->create(['group_id' => $group->id, 'active' => true]);
        Product::factory(2)->create(['group_id' => $group->id, 'active' => false]);
        $activeProducts = Product::query()->where([
            ['group_id', $group->id],
            ['active', true],
        ])->get();
        $cacheKey = $this->getProductsCacheKey($group->id);
        $this->assertEmpty(Cache::get($cacheKey));
        $group->getActiveProducts();
        $this->assertEquals($activeProducts, Cache::get($cacheKey));
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($cacheKey));
    }
}
