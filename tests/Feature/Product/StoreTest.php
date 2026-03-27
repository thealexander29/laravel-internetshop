<?php

namespace Tests\Feature\Product;

use App\Models\Category;
use App\Models\Color;
use App\Models\Group;
use App\Models\Product;
use App\Models\Tag;
use App\Services\BaseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_can_be_stored_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $product = Product::query()->first();
        $this->assertEquals($data['title'], $product->title);
        $this->assertEquals($data['description'], $product->description);
        $this->assertEquals($data['content'], $product->content);
        $this->assertEquals($data['sku'], $product->sku);
    }

    public function test_a_product_cannot_be_stored_by_guest(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_cannot_be_stored_by_user(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsUser()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_full_data_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $tags = Tag::factory(2)->create();
        $colors = Color::factory(2)->create();
        $group = Group::factory()->create();
        $baseService = new BaseService();
        $previewImage = File::create('test_preview_image.jpg');
        $productImages = [
            File::create('test_product_image.jpg'),
            File::create('test_product_image2.jpg'),
        ];
        $data = [
            'title'          => 'Test product',
            'description'    => 'Test product description',
            'content'        => 'Test product content',
            'sku'            => 'test_product',
            'preview_image'  => $previewImage,
            'price'          => 100,
            'old_price'      => 110,
            'count'          => 5,
            'new'            => true,
            'hit'            => false,
            'active'         => true,
            'sort'           => 0,
            'category_id'    => $category->id,
            'tag_ids'        => $tags->pluck('id')->toArray(),
            'color_ids'      => $colors->pluck('id')->toArray(),
            'group_id'       => $group->id,
            'product_images' => $productImages,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $product = Product::query()->find(1);
        $this->assertEquals($data['title'], $product->title);
        $this->assertEquals($data['description'], $product->description);
        $this->assertEquals($data['content'], $product->content);
        $this->assertEquals($data['sku'], $product->sku);
        $this->assertEquals($baseService->getImageFromStorage($previewImage), $product->preview_image);
        Storage::disk($baseService->getStorageDisk())->assertExists($product->preview_image);
        $this->assertEquals($data['price'], $product->price);
        $this->assertEquals($data['old_price'], $product->old_price);
        $this->assertEquals($data['count'], $product->count);
        $this->assertEquals($data['new'], $product->new);
        $this->assertEquals($data['hit'], $product->hit);
        $this->assertEquals($data['active'], $product->active);
        $this->assertEquals($data['sort'], $product->sort);
        $this->assertEquals($data['category_id'], $product->category_id);
        $this->assertEquals($data['tag_ids'], $product->tags->pluck('id')->toArray());
        $this->assertEquals($data['color_ids'], $product->colors->pluck('id')->toArray());
        $this->assertEquals($data['group_id'], $product->group_id);
        foreach ($product->productImages as $key => $value) {
            $this->assertEquals($baseService->getImageFromStorage($productImages[$key]), $value->file_path);
            Storage::disk($baseService->getStorageDisk())->assertExists($value->file_path);
        }
    }

    public function test_a_product_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsAdmin()->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors(['title', 'description', 'content', 'sku']);
        $response->assertInvalid('title');
        $response->assertInvalid('description');
        $response->assertInvalid('content');
        $response->assertInvalid('sku');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_empty_title_cannot_be_stored(): void
    {
        $data = [
            'title'       => '',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_title_cannot_be_stored(): void
    {
        $data = [
            'title'       => 123,
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_empty_description_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => '',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('description');
        $response->assertInvalid('description');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_description_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 123,
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('description');
        $response->assertInvalid('description');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_empty_content_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => '',
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('content');
        $response->assertInvalid('content');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_content_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 123,
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('content');
        $response->assertInvalid('content');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_empty_sku_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => '',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('sku');
        $response->assertInvalid('sku');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_sku_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('sku');
        $response->assertInvalid('sku');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_value_of_sku_cannot_be_stored(): void
    {
        Product::query()->create([
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ]);
        $data = [
            'title'       => 'Test product 2',
            'description' => 'Test product description 2',
            'content'     => 'Test product content 2',
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('sku');
        $response->assertInvalid('sku');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_product_with_invalid_type_of_preview_image_cannot_be_stored(): void
    {
        $data = [
            'title'         => 'Test product',
            'description'   => 'Test product description',
            'content'       => 'Test product content',
            'sku'           => 'test_product',
            'preview_image' => 'test_preview_image',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('preview_image');
        $response->assertInvalid('preview_image');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_price_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
            'price'       => 'test_price',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('price');
        $response->assertInvalid('price');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_old_price_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
            'old_price'   => 'test_old_price',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('old_price');
        $response->assertInvalid('old_price');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_count_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
            'count'       => 'test_count',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('count');
        $response->assertInvalid('count');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_new_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
            'new'         => 'test_new',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('new');
        $response->assertInvalid('new');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_hit_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
            'hit'         => 'test_hit',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('hit');
        $response->assertInvalid('hit');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_active_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
            'active'      => 'test_active',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('active');
        $response->assertInvalid('active');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_sort_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
            'sort'        => 'test_sort',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('sort');
        $response->assertInvalid('sort');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_category_id_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
            'category_id' => 'test_category_id',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('category_id');
        $response->assertInvalid('category_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_value_of_category_id_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
            'category_id' => 10,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('category_id');
        $response->assertInvalid('category_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_tag_ids_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
            'tag_ids'     => 'test_tag_ids',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('tag_ids');
        $response->assertInvalid('tag_ids');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_value_of_tag_ids_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
            'tag_ids'     => [10, 20],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('tag_ids');
        $response->assertInvalid('tag_ids');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_color_ids_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
            'color_ids'   => 'test_color_ids',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('color_ids');
        $response->assertInvalid('color_ids');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_value_of_color_ids_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
            'color_ids'   => [10, 20],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('color_ids');
        $response->assertInvalid('color_ids');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_group_id_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
            'group_id'    => 'test_group_id',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('group_id');
        $response->assertInvalid('group_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_value_of_group_id_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
            'group_id'    => 10,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('group_id');
        $response->assertInvalid('group_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_product_images_cannot_be_stored(): void
    {
        $data = [
            'title'          => 'Test product',
            'description'    => 'Test product description',
            'content'        => 'Test product content',
            'sku'            => 'test_product',
            'product_images' => 'test_product_images',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product_images');
        $response->assertInvalid('product_images');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_index_can_be_refreshed_after_store(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(3)->create(['active' => true]);
        $dataApi = [];
        $keysCacheKey = $this->getKeysCacheKey();
        $indexCacheKey = $this->getIndexCacheKey($dataApi);
        $this->assertFalse(Cache::has($keysCacheKey));
        $this->assertFalse(Cache::has($indexCacheKey));
        $responseApi = $this->postJson($this->getApiIndexUri(), $dataApi);
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($keysCacheKey));
        $this->assertTrue(Cache::has($indexCacheKey));
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($keysCacheKey));
        $this->assertFalse(Cache::has($indexCacheKey));
    }

    public function test_a_product_prices_can_be_refreshed_after_store(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(3)->create(['active' => true]);
        $pricesCacheKey = $this->getPricesCacheKey();
        $this->assertFalse(Cache::has($pricesCacheKey));
        $responseApi = $this->postJson($this->getApiFilterListUri());
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($pricesCacheKey));
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($pricesCacheKey));
    }

    public function test_a_product_tabs_can_be_refreshed_after_store(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(3)->create(['active' => true]);
        $dataApi = [
            'tabs' => ['new'],
        ];
        $keysCacheKey = $this->getKeysCacheKey();
        $tabCacheKey = $this->getTabCacheKey($dataApi);
        $this->assertFalse(Cache::has($keysCacheKey));
        $this->assertFalse(Cache::has($tabCacheKey));
        $responseApi = $this->postJson($this->getApiTabsUri(), $dataApi);
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($keysCacheKey));
        $this->assertTrue(Cache::has($tabCacheKey));
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($keysCacheKey));
        $this->assertFalse(Cache::has($tabCacheKey));
    }

    public function test_a_product_relation_to_the_category_can_be_refreshed_after_store(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $anotherCategory = Category::factory()->create();
        Product::factory()->create(['category_id' => $category->id]);
        Product::factory()->create(['category_id' => $anotherCategory->id]);
        $category->getActiveProducts();
        $anotherCategory->getActiveProducts();
        $categoryProductsCacheKey = $this->getCategoryProductsCacheKey($category->id);
        $anotherCategoryProductsCacheKey = $this->getCategoryProductsCacheKey($anotherCategory->id);
        $this->assertTrue(Cache::has($categoryProductsCacheKey));
        $this->assertTrue(Cache::has($anotherCategoryProductsCacheKey));
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
            'category_id' => $category->id,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($categoryProductsCacheKey));
        $this->assertTrue(Cache::has($anotherCategoryProductsCacheKey));
    }

    public function test_a_product_relation_to_the_group_can_be_refreshed_after_store(): void
    {
        $this->withoutExceptionHandling();
        $group = Group::factory()->create();
        $anotherGroup = Group::factory()->create();
        Product::factory()->create(['group_id' => $group->id]);
        Product::factory()->create(['group_id' => $anotherGroup->id]);
        $group->getActiveProducts();
        $anotherGroup->getActiveProducts();
        $groupProductsCacheKey = $this->getGroupProductsCacheKey($group->id);
        $anotherGroupProductsCacheKey = $this->getGroupProductsCacheKey($anotherGroup->id);
        $this->assertTrue(Cache::has($groupProductsCacheKey));
        $this->assertTrue(Cache::has($anotherGroupProductsCacheKey));
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
            'group_id'    => $group->id,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($groupProductsCacheKey));
        $this->assertTrue(Cache::has($anotherGroupProductsCacheKey));
    }
}
