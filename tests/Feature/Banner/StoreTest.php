<?php

namespace Tests\Feature\Banner;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Services\BaseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_banner_can_be_stored_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $baseService = new BaseService();
        $image = File::create('test_image.jpg');
        $data = [
            'title' => 'Test banner',
            'image' => $image,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $banner = Banner::query()->first();
        $this->assertEquals($data['title'], $banner->title);
        $this->assertEquals($baseService->getImageFromStorage($image), $banner->image);
        Storage::disk($baseService->getStorageDisk())->assertExists($banner->image);
    }

    public function test_a_banner_cannot_be_stored_by_guest(): void
    {
        $image = File::create('test_image.jpg');
        $data = [
            'title' => 'Test banner',
            'image' => $image,
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_banner_cannot_be_stored_by_user(): void
    {
        $image = File::create('test_image.jpg');
        $data = [
            'title' => 'Test banner',
            'image' => $image,
        ];
        $response = $this->actingAsUser()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_banner_with_full_data_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create();
        $category = Category::factory()->create();
        $baseService = new BaseService();
        $image = File::create('test_image.jpg');
        $data = [
            'title'       => 'Test banner',
            'image'       => $image,
            'content'     => 'Test banner content',
            'button_text' => 'Test button text',
            'button_url'  => 'test_button_url',
            'product_id'  => $product->id,
            'category_id' => $category->id,
            'type'        => 'main',
            'active'      => true,
            'sort'        => 0,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $banner = Banner::query()->find(1);
        $this->assertEquals($data['title'], $banner->title);
        $this->assertEquals($baseService->getImageFromStorage($image), $banner->image);
        Storage::disk($baseService->getStorageDisk())->assertExists($banner->image);
        $this->assertEquals($data['content'], $banner->content);
        $this->assertEquals($data['button_text'], $banner->button_text);
        $this->assertEquals($data['button_url'], $banner->button_url);
        $this->assertEquals($data['product_id'], $banner->product_id);
        $this->assertEquals($data['category_id'], $banner->category_id);
        $this->assertEquals($data['type'], $banner->type);
        $this->assertEquals($data['active'], $banner->active);
        $this->assertEquals($data['sort'], $banner->sort);
    }

    public function test_a_banner_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsAdmin()->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors(['title', 'image']);
        $response->assertInvalid('title');
        $response->assertInvalid('image');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_banner_with_empty_title_cannot_be_stored(): void
    {
        $image = File::create('test_image.jpg');
        $data = [
            'title' => '',
            'image' => $image,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_banner_with_invalid_type_of_title_cannot_be_stored(): void
    {
        $image = File::create('test_image.jpg');
        $data = [
            'title' => 123,
            'image' => $image,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_banner_with_empty_image_cannot_be_stored(): void
    {
        $data = [
            'title' => 'Test banner',
            'image'  => '',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('image');
        $response->assertInvalid('image');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_banner_with_invalid_type_of_image_cannot_be_stored(): void
    {
        $data = [
            'title' => 'Test banner',
            'image' => 'test_image',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('image');
        $response->assertInvalid('image');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_banner_with_invalid_type_of_content_cannot_be_stored(): void
    {
        $image = File::create('test_image.jpg');
        $data = [
            'title'     => 'Test banner',
            'image'     => $image,
            'content'   => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('content');
        $response->assertInvalid('content');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_banner_with_invalid_type_of_button_text_cannot_be_stored(): void
    {
        $image = File::create('test_image.jpg');
        $data = [
            'title'       => 'Test banner',
            'image'       => $image,
            'button_text' => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('button_text');
        $response->assertInvalid('button_text');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_banner_with_invalid_type_of_button_url_cannot_be_stored(): void
    {
        $image = File::create('test_image.jpg');
        $data = [
            'title'      => 'Test banner',
            'image'      => $image,
            'button_url' => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('button_url');
        $response->assertInvalid('button_url');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_banner_with_invalid_type_of_product_id_cannot_be_stored(): void
    {
        $image = File::create('test_image.jpg');
        $data = [
            'title'     => 'Test banner',
            'image'     => $image,
            'product_id' => 'test_product_id',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product_id');
        $response->assertInvalid('product_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_banner_with_invalid_value_of_product_id_cannot_be_stored(): void
    {
        $image = File::create('test_image.jpg');
        $data = [
            'title'     => 'Test banner',
            'image'     => $image,
            'product_id' => 10,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product_id');
        $response->assertInvalid('product_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_banner_with_invalid_type_of_category_id_cannot_be_stored(): void
    {
        $image = File::create('test_image.jpg');
        $data = [
            'title'     => 'Test banner',
            'image'     => $image,
            'category_id' => 'test_category_id',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('category_id');
        $response->assertInvalid('category_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_banner_with_invalid_value_of_category_id_cannot_be_stored(): void
    {
        $image = File::create('test_image.jpg');
        $data = [
            'title'     => 'Test banner',
            'image'     => $image,
            'category_id' => 10,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('category_id');
        $response->assertInvalid('category_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_banner_with_invalid_type_of_type_cannot_be_stored(): void
    {
        $image = File::create('test_image.jpg');
        $data = [
            'title' => 'Test banner',
            'image' => $image,
            'type'  => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('type');
        $response->assertInvalid('type');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_banner_with_invalid_type_of_active_cannot_be_stored(): void
    {
        $image = File::create('test_image.jpg');
        $data = [
            'title'     => 'Test banner',
            'image'     => $image,
            'active'    => 'test_active',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('active');
        $response->assertInvalid('active');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_banner_with_invalid_type_of_sort_cannot_be_stored(): void
    {
        $image = File::create('test_image.jpg');
        $data = [
            'title'     => 'Test banner',
            'image'     => $image,
            'sort'      => 'test_sort',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('sort');
        $response->assertInvalid('sort');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_banner_index_can_be_refreshed_after_store(): void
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
        $image = File::create('test_image.jpg');
        $data = [
            'title' => 'Test banner',
            'image' => $image,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($keysCacheKey));
        $this->assertFalse(Cache::has($indexCacheKey));
    }
}
