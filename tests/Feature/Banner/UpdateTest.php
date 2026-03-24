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

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_banner_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $baseService = new BaseService();
        $image = File::create('test_image.jpg');
        $banner = Banner::factory()->create();
        $data = [
            'title' => 'Test banner',
            'image' => $image,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($banner->id), $data);
        $response->assertRedirect($this->getShowUri($banner->id));
        $updatedBanner = Banner::query()->find($banner->id);
        $this->assertEquals($banner->id, $updatedBanner->id);
        $this->assertEquals($data['title'], $updatedBanner->title);
        $this->assertEquals($baseService->getImageFromStorage($image), $updatedBanner->image);
        Storage::disk($baseService->getStorageDisk())->assertExists($updatedBanner->image);
    }

    public function test_a_banner_cannot_be_updated_by_guest(): void
    {
        $banner = Banner::factory()->create();
        $image = File::create('test_image.jpg');
        $data = [
            'title' => 'Test banner',
            'image' => $image,
        ];
        $response = $this->patch($this->getUpdateUri($banner->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_banner_cannot_be_updated_by_user(): void
    {
        $banner = Banner::factory()->create();
        $image = File::create('test_image.jpg');
        $data = [
            'title' => 'Test banner',
            'image' => $image,
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($banner->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_banner_with_full_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create();
        $category = Category::factory()->create();
        $banner = Banner::factory()->create();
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
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($banner->id), $data);
        $response->assertRedirect($this->getShowUri($banner->id));
        $updatedBanner = Banner::query()->find($banner->id);
        $this->assertEquals($banner->id, $updatedBanner->id);
        $this->assertEquals($data['title'], $updatedBanner->title);
        $this->assertEquals($baseService->getImageFromStorage($image), $updatedBanner->image);
        Storage::disk($baseService->getStorageDisk())->assertExists($updatedBanner->image);
        $this->assertEquals($data['content'], $updatedBanner->content);
        $this->assertEquals($data['button_text'], $updatedBanner->button_text);
        $this->assertEquals($data['button_url'], $updatedBanner->button_url);
        $this->assertEquals($data['product_id'], $updatedBanner->product_id);
        $this->assertEquals($data['category_id'], $updatedBanner->category_id);
        $this->assertEquals($data['type'], $updatedBanner->type);
        $this->assertEquals($data['active'], $updatedBanner->active);
        $this->assertEquals($data['sort'], $updatedBanner->sort);
    }

    public function test_a_banner_with_clear_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create();
        $category = Category::factory()->create();
        Banner::factory()->create();
        $image = File::create('test_image.jpg');
        $banner = Banner::factory()->create([
            'title'       => 'Test banner',
            'image'       => $image,
            'content'     => 'Test banner content',
            'button_text' => 'Test button text',
            'button_url'  => 'test_button_url',
            'product_id'  => $product->id,
            'category_id' => $category->id,
            'type'        => 'section',
            'active'      => true,
            'sort'        => 10,
        ]);
        $this->assertNotEmpty($banner->content);
        $this->assertNotEmpty($banner->button_text);
        $this->assertNotEmpty($banner->button_url);
        $this->assertNotEmpty($banner->product_id);
        $this->assertNotEmpty($banner->category_id);
        $this->assertNotEquals(Banner::getDefaultType(), $banner->type);
        $this->assertNotEmpty($banner->active);
        $this->assertNotEmpty($banner->sort);
        $data = [
            'title'       => $banner->title,
            'image'       => $image,
            'content'     => null,
            'button_text' => null,
            'button_url'  => null,
            'product_id'  => null,
            'category_id' => null,
            'type'        => null,
            'active'      => null,
            'sort'        => null,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($banner->id), $data);
        $response->assertRedirect($this->getShowUri($banner->id));
        $updatedBanner = Banner::query()->find($banner->id);
        $this->assertEquals($banner->id, $updatedBanner->id);
        $this->assertEmpty($updatedBanner->button_text);
        $this->assertEmpty($updatedBanner->button_url);
        $this->assertEmpty($updatedBanner->product_id);
        $this->assertEmpty($updatedBanner->category_id);
        $this->assertEquals(Banner::getDefaultType(), $updatedBanner->type);
        $this->assertEmpty($updatedBanner->active);
        $this->assertEmpty($updatedBanner->sort);
    }

    public function test_a_banner_with_empty_data_cannot_be_updated(): void
    {
        $banner = Banner::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($banner->id));
        $response->assertRedirectBackWithErrors(['title', 'image']);
        $response->assertInvalid('title');
        $response->assertInvalid('image');
    }

    public function test_a_banner_with_empty_title_cannot_be_updated(): void
    {
        $banner = Banner::factory()->create();
        $image = File::create('test_image.jpg');
        $data = [
            'title' => '',
            'image' => $image,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($banner->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_banner_with_invalid_type_of_title_cannot_be_updated(): void
    {
        $banner = Banner::factory()->create();
        $image = File::create('test_image.jpg');
        $data = [
            'title' => 123,
            'image' => $image,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($banner->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_banner_with_empty_image_cannot_be_updated(): void
    {
        $banner = Banner::factory()->create();
        $data = [
            'title' => $banner->title,
            'image' => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($banner->id), $data);
        $response->assertRedirectBackWithErrors('image');
        $response->assertInvalid('image');
    }

    public function test_a_banner_with_invalid_type_of_image_cannot_be_updated(): void
    {
        $banner = Banner::factory()->create();
        $data = [
            'title' => $banner->title,
            'image' => 'test_image',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($banner->id), $data);
        $response->assertRedirectBackWithErrors('image');
        $response->assertInvalid('image');
    }

    public function test_a_banner_with_invalid_type_of_button_text_cannot_be_updated(): void
    {
        $banner = Banner::factory()->create();
        $image = File::create('test_image.jpg');
        $data = [
            'title'       => $banner->title,
            'image'       => $image,
            'button_text' => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($banner->id), $data);
        $response->assertRedirectBackWithErrors('button_text');
        $response->assertInvalid('button_text');
    }

    public function test_a_banner_with_invalid_type_of_button_url_cannot_be_updated(): void
    {
        $banner = Banner::factory()->create();
        $image = File::create('test_image.jpg');
        $data = [
            'title'      => $banner->title,
            'image'      => $image,
            'button_url' => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($banner->id), $data);
        $response->assertRedirectBackWithErrors('button_url');
        $response->assertInvalid('button_url');
    }

    public function test_a_banner_with_invalid_type_of_product_id_cannot_be_updated(): void
    {
        $banner = Banner::factory()->create();
        $image = File::create('test_image.jpg');
        $data = [
            'title'      => $banner->title,
            'image'      => $image,
            'product_id' => 'test_product_id',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($banner->id), $data);
        $response->assertRedirectBackWithErrors('product_id');
        $response->assertInvalid('product_id');
    }

    public function test_a_banner_with_invalid_value_of_product_id_cannot_be_updated(): void
    {
        $banner = Banner::factory()->create();
        $image = File::create('test_image.jpg');
        $data = [
            'title'      => $banner->title,
            'image'      => $image,
            'product_id' => 10,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($banner->id), $data);
        $response->assertRedirectBackWithErrors('product_id');
        $response->assertInvalid('product_id');
    }

    public function test_a_banner_with_invalid_type_of_category_id_cannot_be_updated(): void
    {
        $banner = Banner::factory()->create();
        $image = File::create('test_image.jpg');
        $data = [
            'title'       => $banner->title,
            'image'       => $image,
            'category_id' => 'test_category_id',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($banner->id), $data);
        $response->assertRedirectBackWithErrors('category_id');
        $response->assertInvalid('category_id');
    }

    public function test_a_banner_with_invalid_value_of_category_id_cannot_be_updated(): void
    {
        $banner = Banner::factory()->create();
        $image = File::create('test_image.jpg');
        $data = [
            'title'       => $banner->title,
            'image'       => $image,
            'category_id' => 10,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($banner->id), $data);
        $response->assertRedirectBackWithErrors('category_id');
        $response->assertInvalid('category_id');
    }

    public function test_a_banner_with_invalid_type_of_type_cannot_be_updated(): void
    {
        $banner = Banner::factory()->create();
        $image = File::create('test_image.jpg');
        $data = [
            'title'      => $banner->title,
            'image'      => $image,
            'type' => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($banner->id), $data);
        $response->assertRedirectBackWithErrors('type');
        $response->assertInvalid('type');
    }

    public function test_a_banner_with_invalid_type_of_active_cannot_be_updated(): void
    {
        $banner = Banner::factory()->create();
        $image = File::create('test_image.jpg');
        $data = [
            'title'  => $banner->title,
            'image'  => $image,
            'active' => 'test_active',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($banner->id), $data);
        $response->assertRedirectBackWithErrors('active');
        $response->assertInvalid('active');
    }

    public function test_a_banner_with_invalid_type_of_sort_cannot_be_updated(): void
    {
        $banner = Banner::factory()->create();
        $image = File::create('test_image.jpg');
        $data = [
            'title'  => $banner->title,
            'image'  => $image,
            'sort'   => 'test_sort',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($banner->id), $data);
        $response->assertRedirectBackWithErrors('sort');
        $response->assertInvalid('sort');
    }

    public function test_a_banner_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $image = File::create('test_image.jpg');
        $data = [
            'title' => 'Test banner',
            'image' => $image,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_banner_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $image = File::create('test_image.jpg');
        $data = [
            'title' => 'Test banner',
            'image' => $image,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }

    public function test_a_banner_index_can_be_refreshed_after_update(): void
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
        $banner = Banner::find(2);
        $data = [
            'title' => 'Test banner',
            'image' => $image,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($banner->id), $data);
        $response->assertRedirect($this->getShowUri($banner->id));
        $this->assertFalse(Cache::has($keysCacheKey));
        $this->assertFalse(Cache::has($indexCacheKey));
    }
}
