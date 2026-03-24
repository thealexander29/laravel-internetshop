<?php

namespace Tests\Feature\Banner;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class DeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_banner_can_be_deleted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $banner = Banner::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($banner->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_banner_cannot_be_deleted_by_guest(): void
    {
        $banner = Banner::factory()->create();
        $response = $this->delete($this->getDeleteUri($banner->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_banner_cannot_be_deleted_by_user(): void
    {
        $banner = Banner::factory()->create();
        $response = $this->actingAsUser()->delete($this->getDeleteUri($banner->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_banner_with_invalid_type_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri('test'));
        $response->assertNotFound();
    }

    public function test_a_banner_with_invalid_value_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri(10));
        $response->assertNotFound();
    }

    public function test_a_banner_index_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(2)->create();
        Product::factory(2)->create();
        Banner::factory(3)->create(['type' => 'main', 'active' => true]);
        $dataApi = [
            'types' => ['main'],
        ];
        $keysCacheKey = $this->getKeysCacheKey();
        $indexCacheKey = $this->getIndexCacheKey($dataApi);
        $this->assertFalse(Cache::has($keysCacheKey));
        $this->assertFalse(Cache::has($indexCacheKey));
        $responseApi = $this->postJson($this->getApiIndexUri(), $dataApi);
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($keysCacheKey));
        $this->assertTrue(Cache::has($indexCacheKey));
        $banner = Banner::find(2);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($banner->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($keysCacheKey));
        $this->assertFalse(Cache::has($indexCacheKey));
    }
}
