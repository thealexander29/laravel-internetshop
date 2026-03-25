<?php

namespace Tests\Feature\Category;

use App\Models\Category;
use App\Services\BaseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_category_can_be_stored_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'title' => 'Test category',
            'code'  => 'test_category',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $category = Category::query()->first();
        $this->assertEquals($data['title'], $category->title);
        $this->assertEquals($data['code'], $category->code);
    }

    public function test_a_category_cannot_be_stored_by_guest(): void
    {
        $data = [
            'title' => 'Test category',
            'code'  => 'test_category',
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_cannot_be_stored_by_user(): void
    {
        $data = [
            'title' => 'Test category',
            'code'  => 'test_category',
        ];
        $response = $this->actingAsUser()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_with_full_data_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        Category::query()->create([
            'title' => 'Parent category',
            'code'  => 'parent_category',
        ]);
        $baseService = new BaseService();
        $previewImage = File::create('test_preview_image.jpg');
        $backgroundImage = File::create('test_background_image.jpg');
        $data = [
            'title'            => 'Test category',
            'code'             => 'test_category',
            'preview_image'    => $previewImage,
            'background_image' => $backgroundImage,
            'active'           => true,
            'sort'             => 0,
            'parent_id'        => 1,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 2);
        $category = Category::query()->find(2);
        $this->assertEquals($data['title'], $category->title);
        $this->assertEquals($data['code'], $category->code);
        $this->assertEquals($baseService->getImageFromStorage($previewImage), $category->preview_image);
        Storage::disk($baseService->getStorageDisk())->assertExists($category->preview_image);
        $this->assertEquals($baseService->getImageFromStorage($backgroundImage), $category->background_image);
        Storage::disk($baseService->getStorageDisk())->assertExists($category->background_image);
        $this->assertEquals($data['active'], $category->active);
        $this->assertEquals($data['sort'], $category->sort);
        $this->assertEquals($data['parent_id'], $category->parent_id);
    }

    public function test_a_category_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsAdmin()->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors(['title', 'code']);
        $response->assertInvalid('title');
        $response->assertInvalid('code');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_with_empty_title_cannot_be_stored(): void
    {
        $data = [
            'title' => '',
            'code'  => 'test_category',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_with_invalid_type_of_title_cannot_be_stored(): void
    {
        $data = [
            'title' => 123,
            'code'  => 'test_category',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_with_empty_code_cannot_be_stored(): void
    {
        $data = [
            'title' => 'Test category',
            'code'  => '',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_with_invalid_type_of_code_cannot_be_stored(): void
    {
        $data = [
            'title' => 'Test category',
            'code'  => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_with_invalid_value_of_code_cannot_be_stored(): void
    {
        Category::query()->create([
            'title' => 'Test category',
            'code'  => 'test_category',
        ]);
        $data = [
            'title' => 'Test category 2',
            'code'  => 'test_category',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_category_with_invalid_type_of_preview_image_cannot_be_stored(): void
    {
        $data = [
            'title'         => 'Test category',
            'code'          => 'test_category',
            'preview_image' => 'test_preview_image',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('preview_image');
        $response->assertInvalid('preview_image');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_with_invalid_type_of_background_image_cannot_be_stored(): void
    {
        $data = [
            'title'            => 'Test category',
            'code'             => 'test_category',
            'background_image' => 'test_background_image',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('background_image');
        $response->assertInvalid('background_image');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_with_invalid_type_of_active_cannot_be_stored(): void
    {
        $data = [
            'title'     => 'Test category',
            'code'      => 'test_category',
            'active'    => 'test_active',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('active');
        $response->assertInvalid('active');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_with_invalid_type_of_sort_cannot_be_stored(): void
    {
        $data = [
            'title'     => 'Test category',
            'code'      => 'test_category',
            'sort'      => 'test_sort',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('sort');
        $response->assertInvalid('sort');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_with_invalid_type_of_parent_id_cannot_be_stored(): void
    {
        $data = [
            'title'     => 'Test category',
            'code'      => 'test_category',
            'parent_id' => 'test_parent_id',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_with_invalid_value_of_parent_id_cannot_be_stored(): void
    {
        $data = [
            'title'     => 'Test category',
            'code'      => 'test_category',
            'parent_id' => 10,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_index_can_be_refreshed_after_store(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(3)->create(['active' => true]);
        Category::factory(3)->create(['parent_id' => 1, 'active' => true]);
        $indexCacheKey = $this->getIndexCacheKey();
        $this->assertFalse(Cache::has($indexCacheKey));
        $responseApi = $this->getJson($this->getApiIndexUri());
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($indexCacheKey));
        $data = [
            'title' => 'Test category',
            'code'  => 'test_category',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($indexCacheKey));
    }

    public function test_a_category_catalog_can_be_refreshed_after_store(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(3)->create(['active' => true]);
        Category::factory(3)->create(['parent_id' => 1, 'active' => true]);
        $catalogCacheKey = $this->getCatalogCacheKey();
        $this->assertFalse(Cache::has($catalogCacheKey));
        $responseApi = $this->postJson($this->getApiCatalogUri());
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($catalogCacheKey));
        $data = [
            'title' => 'Test category',
            'code'  => 'test_category',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($catalogCacheKey));
    }

    public function test_a_category_relation_to_the_children_can_be_refreshed_after_store(): void
    {
        $this->withoutExceptionHandling();
        $parent = Category::factory()->create(['parent_id' => null]);
        $anotherParent = Category::factory()->create(['parent_id' => null]);
        Category::factory()->create(['parent_id' => $parent->id]);
        Category::factory()->create(['parent_id' => $anotherParent->id]);
        $parent->getActiveChildren();
        $anotherParent->getActiveChildren();
        $childrenCacheKey = $this->getChildrenCacheKey($parent->id);
        $anotherChildrenCacheKey = $this->getChildrenCacheKey($anotherParent->id);
        $this->assertTrue(Cache::has($childrenCacheKey));
        $this->assertTrue(Cache::has($anotherChildrenCacheKey));
        $data = [
            'title'     => 'Test category',
            'code'      => 'test_category',
            'parent_id' => $parent->id,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($childrenCacheKey));
        $this->assertTrue(Cache::has($anotherChildrenCacheKey));
    }
}
