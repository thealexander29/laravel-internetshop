<?php

namespace Tests\Feature\Category;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Services\BaseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_category_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $data = [
            'title' => 'Test category',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirect($this->getShowUri($category->id));
        $updatedCategory = Category::query()->find($category->id);
        $this->assertEquals($category->id, $updatedCategory->id);
        $this->assertEquals($data['title'], $updatedCategory->title);
        $this->assertEquals($data['code'], $updatedCategory->code);
    }

    public function test_a_category_cannot_be_updated_by_guest(): void
    {
        $category = Category::factory()->create();
        $data = [
            'title' => 'Test category',
            'code'  => 'test_code',
        ];
        $response = $this->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_category_cannot_be_updated_by_user(): void
    {
        $category = Category::factory()->create();
        $data = [
            'title' => 'Test category',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_category_with_full_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(2)->create();
        $category = Category::factory()->create();
        $baseService = new BaseService();
        $previewImage = File::create('test_preview_image.jpg');
        $backgroundImage = File::create('test_background_image.jpg');
        $data = [
            'title'            => 'Test category',
            'code'             => 'test_code',
            'preview_image'    => $previewImage,
            'background_image' => $backgroundImage,
            'active'           => true,
            'sort'             => 10,
            'parent_id'        => 2,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirect($this->getShowUri($category->id));
        $updatedCategory = Category::query()->find($category->id);
        $this->assertEquals($category->id, $updatedCategory->id);
        $this->assertEquals($data['title'], $updatedCategory->title);
        $this->assertEquals($data['code'], $updatedCategory->code);
        $this->assertEquals($baseService->getImageFromStorage($previewImage), $updatedCategory->preview_image);
        Storage::disk($baseService->getStorageDisk())->assertExists($updatedCategory->preview_image);
        $this->assertEquals($baseService->getImageFromStorage($backgroundImage), $updatedCategory->background_image);
        Storage::disk($baseService->getStorageDisk())->assertExists($updatedCategory->background_image);
        $this->assertEquals($data['active'], $updatedCategory->active);
        $this->assertEquals($data['sort'], $updatedCategory->sort);
        $this->assertEquals($data['parent_id'], $updatedCategory->parent_id);
    }

    public function test_a_category_with_clear_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create();
        $category = Category::factory()->create([
            'title'            => 'Test category',
            'code'             => 'test_code',
            'preview_image'    => 'test_preview_image.jpg',
            'background_image' => 'test_background_image.jpg',
            'active'           => true,
            'sort'             => 10,
            'parent_id'        => 1,
        ]);
        $this->assertNotEmpty($category->preview_image);
        $this->assertNotEmpty($category->background_image);
        $this->assertNotEmpty($category->active);
        $this->assertNotEmpty($category->sort);
        $this->assertNotEmpty($category->parent_id);
        $data = [
            'category_id'            => $category->id,
            'title'                  => $category->title,
            'code'                   => $category->code,
            'preview_image_clear'    => true,
            'background_image_clear' => true,
            'active'                 => null,
            'sort'                   => null,
            'parent_id'              => null,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirect($this->getShowUri($category->id));
        $updatedCategory = Category::query()->find($category->id);
        $this->assertEquals($category->id, $updatedCategory->id);
        $this->assertEmpty($updatedCategory->preview_image);
        $this->assertEmpty($updatedCategory->background_image);
        $this->assertEmpty($updatedCategory->active);
        $this->assertEmpty($updatedCategory->sort);
        $this->assertEmpty($updatedCategory->parent_id);
    }

    public function test_a_category_with_empty_data_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id));
        $response->assertRedirectBackWithErrors(['title', 'code']);
        $response->assertInvalid('title');
        $response->assertInvalid('code');
    }

    public function test_a_category_with_empty_title_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'category_id' => $category->id,
            'title'       => '',
            'code'        => $category->code,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_category_with_invalid_type_of_title_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'category_id' => $category->id,
            'title'       => 123,
            'code'        => $category->code,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_category_with_empty_code_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'category_id' => $category->id,
            'title'       => $category->title,
            'code'        => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
    }

    public function test_a_category_with_invalid_type_of_code_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'category_id' => $category->id,
            'title'       => $category->title,
            'code'        => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
    }

    public function test_a_category_with_invalid_value_of_code_cannot_be_updated(): void
    {
        Category::query()->create([
            'title' => 'Test category',
            'code'  => 'test_code',
        ]);
        $category = Category::factory()->create();
        $data = [
            'category_id' => $category->id,
            'title'       => $category->title,
            'code'        => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
    }

    public function test_a_category_with_invalid_type_of_preview_image_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'category_id'   => $category->id,
            'title'         => $category->title,
            'code'          => $category->code,
            'preview_image' => 'test_preview_image',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirectBackWithErrors('preview_image');
        $response->assertInvalid('preview_image');
    }

    public function test_a_category_with_invalid_type_of_background_image_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'category_id'      => $category->id,
            'title'            => $category->title,
            'code'             => $category->code,
            'background_image' => 'test_background_image',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirectBackWithErrors('background_image');
        $response->assertInvalid('background_image');
    }

    public function test_a_category_with_invalid_type_of_active_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'category_id' => $category->id,
            'title'       => $category->title,
            'code'        => $category->code,
            'active'      => 'test_active',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirectBackWithErrors('active');
        $response->assertInvalid('active');
    }

    public function test_a_category_with_invalid_type_of_sort_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'category_id' => $category->id,
            'title'       => $category->title,
            'code'        => $category->code,
            'sort'        => 'test_sort',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirectBackWithErrors('sort');
        $response->assertInvalid('sort');
    }

    public function test_a_category_with_invalid_type_of_parent_id_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'category_id' => $category->id,
            'title'       => $category->title,
            'code'        => $category->code,
            'parent_id'   => 'test_parent_id',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
    }

    public function test_a_category_with_invalid_value_of_parent_id_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'category_id' => $category->id,
            'title'       => $category->title,
            'code'        => $category->code,
            'parent_id'   => 10,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
    }

    public function test_a_category_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test category',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_category_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test category',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }

    public function test_a_category_index_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(3)->create(['active' => true]);
        Category::factory(3)->create(['parent_id' => 1, 'active' => true]);
        $indexCacheKey = $this->getIndexCacheKey();
        $this->assertFalse(Cache::has($indexCacheKey));
        $responseApi = $this->getJson($this->getApiIndexUri());
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($indexCacheKey));
        $category = Category::find(2);
        $data = [
            'title' => 'Test category',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirect($this->getShowUri($category->id));
        $this->assertFalse(Cache::has($indexCacheKey));
    }

    public function test_a_category_catalog_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(3)->create(['active' => true]);
        Category::factory(3)->create(['parent_id' => 1, 'active' => true]);
        $catalogCacheKey = $this->getCatalogCacheKey();
        $this->assertFalse(Cache::has($catalogCacheKey));
        $responseApi = $this->postJson($this->getApiCatalogUri());
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($catalogCacheKey));
        $category = Category::find(2);
        $data = [
            'title' => 'Test category',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirect($this->getShowUri($category->id));
        $this->assertFalse(Cache::has($catalogCacheKey));
    }

    public function test_a_category_show_by_id_can_be_refreshed_after_update(): void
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
        $data = [
            'category_id' => $category->id,
            'title'       => 'Test category',
            'code'        => $category->code,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirect($this->getShowUri($category->id));
        $this->assertFalse(Cache::has($showByIdCacheKey));
    }

    public function test_a_category_show_by_code_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create(['active' => true]);
        $showByCodeCacheKey = $this->getShowByCodeCacheKey($category->code);
        $this->assertFalse(Cache::has($showByCodeCacheKey));
        $responseApi = $this->getJson($this->getApiShowUri($category->code));
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($showByCodeCacheKey));
        $data = [
            'category_id' => $category->id,
            'title'       => 'Test category',
            'code'        => $category->code,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirect($this->getShowUri($category->id));
        $this->assertFalse(Cache::has($showByCodeCacheKey));
    }

    public function test_a_category_show_by_code_can_be_refreshed_after_update_code(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create(['active' => true, 'code' => 'test_category_before']);
        $showByCodeCacheKey = $this->getShowByCodeCacheKey($category->code);
        $this->assertFalse(Cache::has($showByCodeCacheKey));
        $responseApi = $this->getJson($this->getApiShowUri($category->code));
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($showByCodeCacheKey));
        $data = [
            'category_id' => $category->id,
            'title'       => 'Test category',
            'code'        => 'test_category_after',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirect($this->getShowUri($category->id));
        $this->assertFalse(Cache::has($showByCodeCacheKey));
    }

    public function test_a_category_relation_to_the_product_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(2)->create();
        $category = Category::factory()->create();
        $anotherCategory = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $anotherProduct = Product::factory()->create(['category_id' => $anotherCategory->id]);
        $product->getCategory();
        $anotherProduct->getCategory();
        $productCategoryCacheKey = $this->getProductCategoryCacheKey($product->id);
        $anotherProductCategoryCacheKey = $this->getProductCategoryCacheKey($anotherProduct->id);
        $this->assertTrue(Cache::has($productCategoryCacheKey));
        $this->assertTrue(Cache::has($anotherProductCategoryCacheKey));
        $data = [
            'title' => 'Test category',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirect($this->getShowUri($category->id));
        $this->assertFalse(Cache::has($productCategoryCacheKey));
        $this->assertTrue(Cache::has($anotherProductCategoryCacheKey));
    }

    public function test_a_category_relation_to_the_banner_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        Banner::factory(2)->create();
        $category = Category::factory()->create();
        $anotherCategory = Category::factory()->create();
        $banner = Banner::factory()->create(['category_id' => $category->id]);
        $anotherBanner = Banner::factory()->create(['category_id' => $anotherCategory->id]);
        $banner->getCategory();
        $anotherBanner->getCategory();
        $bannerCategoryCacheKey = $this->getBannerCategoryCacheKey($banner->id);
        $anotherBannerCategoryCacheKey = $this->getBannerCategoryCacheKey($anotherBanner->id);
        $this->assertTrue(Cache::has($bannerCategoryCacheKey));
        $this->assertTrue(Cache::has($anotherBannerCategoryCacheKey));
        $data = [
            'title' => 'Test category',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirect($this->getShowUri($category->id));
        $this->assertFalse(Cache::has($bannerCategoryCacheKey));
        $this->assertTrue(Cache::has($anotherBannerCategoryCacheKey));
    }

    public function test_a_category_relation_to_the_parent_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create(['parent_id' => null]);
        $anotherCategory = Category::factory()->create(['parent_id' => null]);
        $child = Category::factory()->create(['parent_id' => $category->id]);
        $anotherChild = Category::factory()->create(['parent_id' => $anotherCategory->id]);
        $child->getParent();
        $anotherChild->getParent();
        $parentCacheKey = $this->getParentCacheKey($child->id);
        $anotherParentCacheKey = $this->getParentCacheKey($anotherChild->id);
        $this->assertTrue(Cache::has($parentCacheKey));
        $this->assertTrue(Cache::has($anotherParentCacheKey));
        $data = [
            'title' => 'Test category',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirect($this->getShowUri($category->id));
        $this->assertFalse(Cache::has($parentCacheKey));
        $this->assertTrue(Cache::has($anotherParentCacheKey));
    }

    public function test_a_category_relation_to_the_children_can_be_refreshed_after_update(): void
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
        $data = [
            'title' => 'Test category',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirect($this->getShowUri($category->id));
        $this->assertFalse(Cache::has($childrenCacheKey));
        $this->assertTrue(Cache::has($anotherChildrenCacheKey));
    }

    public function test_a_category_relation_to_the_children_can_be_refreshed_after_update_relation(): void
    {
        $this->withoutExceptionHandling();
        $parentBefore = Category::factory()->create(['parent_id' => null]);
        $parentAfter = Category::factory()->create(['parent_id' => null]);
        $anotherParent = Category::factory()->create(['parent_id' => null]);
        Category::factory()->create(['parent_id' => $parentBefore->id]);
        Category::factory()->create(['parent_id' => $parentAfter->id]);
        Category::factory()->create(['parent_id' => $anotherParent->id]);
        $category = Category::factory()->create([
            'parent_id' => $parentBefore->id,
        ]);
        $parentBefore->getActiveChildren();
        $parentAfter->getActiveChildren();
        $anotherParent->getActiveChildren();
        $childrenBeforeCacheKey = $this->getChildrenCacheKey($parentBefore->id);
        $childrenAfterCacheKey = $this->getChildrenCacheKey($parentAfter->id);
        $anotherChildrenCacheKey = $this->getChildrenCacheKey($anotherParent->id);
        $this->assertTrue(Cache::has($childrenBeforeCacheKey));
        $this->assertTrue(Cache::has($childrenAfterCacheKey));
        $this->assertTrue(Cache::has($anotherChildrenCacheKey));
        $data = [
            'title'     => 'Test category',
            'code'      => 'test_code',
            'parent_id' => $parentAfter->id,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirect($this->getShowUri($category->id));
        $this->assertFalse(Cache::has($childrenBeforeCacheKey));
        $this->assertFalse(Cache::has($childrenAfterCacheKey));
        $this->assertTrue(Cache::has($anotherChildrenCacheKey));
    }
}
