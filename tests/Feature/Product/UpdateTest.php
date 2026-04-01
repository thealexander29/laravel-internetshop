<?php

namespace Tests\Feature\Product;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Color;
use App\Models\Group;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductReview;
use App\Models\Tag;
use App\Models\User;
use App\Services\BaseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create();
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getShowUri($product->id));
        $updatedProduct = Product::query()->find($product->id);
        $this->assertEquals($product->id, $updatedProduct->id);
        $this->assertEquals($data['title'], $updatedProduct->title);
        $this->assertEquals($data['description'], $updatedProduct->description);
        $this->assertEquals($data['content'], $updatedProduct->content);
        $this->assertEquals($data['sku'], $updatedProduct->sku);
    }

    public function test_a_product_cannot_be_updated_by_guest(): void
    {
        $product = Product::factory()->create();
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ];
        $response = $this->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_product_cannot_be_updated_by_user(): void
    {
        $product = Product::factory()->create();
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_product_with_full_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create();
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
            'hit'            => true,
            'active'         => true,
            'sort'           => 10,
            'category_id'    => $category->id,
            'tag_ids'        => $tags->pluck('id')->toArray(),
            'color_ids'      => $colors->pluck('id')->toArray(),
            'group_id'       => $group->id,
            'product_images' => $productImages,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getShowUri($product->id));
        $updatedProduct = Product::query()->find($product->id);
        $this->assertEquals($product->id, $updatedProduct->id);
        $this->assertEquals($data['title'], $updatedProduct->title);
        $this->assertEquals($data['description'], $updatedProduct->description);
        $this->assertEquals($data['content'], $updatedProduct->content);
        $this->assertEquals($data['sku'], $updatedProduct->sku);
        $this->assertEquals($baseService->getImageFromStorage($previewImage), $updatedProduct->preview_image);
        Storage::disk($baseService->getStorageDisk())->assertExists($updatedProduct->preview_image);
        $this->assertEquals($data['price'], $updatedProduct->price);
        $this->assertEquals($data['old_price'], $updatedProduct->old_price);
        $this->assertEquals($data['count'], $updatedProduct->count);
        $this->assertEquals($data['new'], $updatedProduct->new);
        $this->assertEquals($data['hit'], $updatedProduct->hit);
        $this->assertEquals($data['active'], $updatedProduct->active);
        $this->assertEquals($data['sort'], $updatedProduct->sort);
        $this->assertEquals($data['category_id'], $updatedProduct->category_id);
        $this->assertEquals($data['tag_ids'], $updatedProduct->tags->pluck('id')->toArray());
        $this->assertEquals($data['color_ids'], $updatedProduct->colors->pluck('id')->toArray());
        $this->assertEquals($data['group_id'], $updatedProduct->group_id);
        foreach ($updatedProduct->productImages as $key => $value) {
            $this->assertEquals($baseService->getImageFromStorage($productImages[$key]), $value->file_path);
            Storage::disk($baseService->getStorageDisk())->assertExists($value->file_path);
        }
    }

    public function test_a_product_with_clear_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $group = Group::factory()->create();
        $product = Product::factory()->create([
            'title'          => 'Test product',
            'description'    => 'Test product description',
            'content'        => 'Test product content',
            'sku'            => 'test_product',
            'preview_image'  => 'test_preview_image.jpg',
            'price'          => 100,
            'old_price'      => 110,
            'count'          => 5,
            'new'            => true,
            'hit'            => true,
            'active'         => true,
            'sort'           => 10,
            'category_id'    => $category->id,
            'group_id'       => $group->id,
        ]);
        $tags = Tag::factory(2)->create();
        $tagsIds = $tags->pluck('id')->toArray();
        $product->tags()->attach($tagsIds);
        $colors = Color::factory(2)->create();
        $colorIds = $colors->pluck('id')->toArray();
        $product->colors()->attach($colorIds);
        ProductImage::factory(2)->create([
            'product_id' => $product->id,
        ]);
        $productImagesClear = [];
        foreach ($product->productImages as $value) {
            $productImagesClear[] = $value->file_path;
        }
        $this->assertNotEmpty($product->preview_image);
        $this->assertNotEmpty($product->price);
        $this->assertNotEmpty($product->old_price);
        $this->assertNotEmpty($product->count);
        $this->assertNotEmpty($product->new);
        $this->assertNotEmpty($product->hit);
        $this->assertNotEmpty($product->active);
        $this->assertNotEmpty($product->sort);
        $this->assertNotEmpty($product->category_id);
        $this->assertNotEmpty($product->tags);
        $this->assertNotEmpty($product->colors);
        $this->assertNotEmpty($product->group_id);
        $this->assertNotEmpty($product->productImages);
        $data = [
            'product_id'           => $product->id,
            'title'                => $product->title,
            'description'          => $product->description,
            'content'              => $product->content,
            'sku'                  => $product->sku,
            'preview_image_clear'  => true,
            'price'                => null,
            'old_price'            => null,
            'count'                => null,
            'new'                  => null,
            'hit'                  => null,
            'active'               => null,
            'sort'                 => null,
            'category_id'          => null,
            'tag_ids'              => null,
            'color_ids'            => null,
            'group_id'             => null,
            'product_images_clear' => $productImagesClear,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getShowUri($product->id));
        $updatedProduct = Product::query()->find($product->id);
        $this->assertEquals($product->id, $updatedProduct->id);
        $this->assertEmpty($updatedProduct->preview_image);
        $this->assertEmpty($updatedProduct->price);
        $this->assertEmpty($updatedProduct->old_price);
        $this->assertEmpty($updatedProduct->count);
        $this->assertEmpty($updatedProduct->new);
        $this->assertEmpty($updatedProduct->hit);
        $this->assertEmpty($updatedProduct->active);
        $this->assertEmpty($updatedProduct->sort);
        $this->assertEmpty($updatedProduct->category_id);
        $this->assertEmpty($updatedProduct->tags);
        $this->assertEmpty($updatedProduct->colors);
        $this->assertEmpty($updatedProduct->group_id);
        $this->assertEmpty($updatedProduct->productImages);
    }

    public function test_a_product_with_empty_data_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id));
        $response->assertRedirectBackWithErrors(['title', 'description', 'content', 'sku']);
        $response->assertInvalid('title');
        $response->assertInvalid('description');
        $response->assertInvalid('content');
        $response->assertInvalid('sku');
    }

    public function test_a_product_with_empty_title_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => '',
            'description' => $product->description,
            'content'     => $product->content,
            'sku'         => $product->sku,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_product_with_invalid_type_of_title_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => 123,
            'description' => $product->description,
            'content'     => $product->content,
            'sku'         => $product->sku,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_product_with_empty_description_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => '',
            'content'     => $product->content,
            'sku'         => $product->sku,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('description');
        $response->assertInvalid('description');
    }

    public function test_a_product_with_invalid_type_of_description_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => 123,
            'content'     => $product->content,
            'sku'         => $product->sku,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('description');
        $response->assertInvalid('description');
    }

    public function test_a_product_with_empty_content_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'content'     => '',
            'sku'         => $product->sku,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('content');
        $response->assertInvalid('content');
    }

    public function test_a_product_with_invalid_type_of_content_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'content'     => 123,
            'sku'         => $product->sku,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('content');
        $response->assertInvalid('content');
    }

    public function test_a_product_with_empty_sku_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'content'     => $product->content,
            'sku'         => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('sku');
        $response->assertInvalid('sku');
    }

    public function test_a_product_with_invalid_type_of_sku_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'content'     => $product->content,
            'sku'         => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('sku');
        $response->assertInvalid('sku');
    }

    public function test_a_product_with_invalid_value_of_sku_cannot_be_updated(): void
    {
        Product::query()->create([
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ]);
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'content'     => $product->content,
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('sku');
        $response->assertInvalid('sku');
    }

    public function test_a_product_with_invalid_type_of_preview_image_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'    => $product->id,
            'title'         => $product->title,
            'description'   => $product->description,
            'content'       => $product->content,
            'sku'           => $product->sku,
            'preview_image' => 'test_preview_image',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('preview_image');
        $response->assertInvalid('preview_image');
    }

    public function test_a_product_with_invalid_type_of_price_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'content'     => $product->content,
            'sku'         => $product->sku,
            'price'       => 'test_price',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('price');
        $response->assertInvalid('price');
    }

    public function test_a_product_with_invalid_type_of_old_price_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'content'     => $product->content,
            'sku'         => $product->sku,
            'old_price'   => 'test_old_price',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('old_price');
        $response->assertInvalid('old_price');
    }

    public function test_a_product_with_invalid_type_of_count_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'content'     => $product->content,
            'sku'         => $product->sku,
            'count'       => 'test_count',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('count');
        $response->assertInvalid('count');
    }

    public function test_a_product_with_invalid_type_of_new_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'content'     => $product->content,
            'sku'         => $product->sku,
            'new'         => 'test_new',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('new');
        $response->assertInvalid('new');
    }

    public function test_a_product_with_invalid_type_of_hit_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'content'     => $product->content,
            'sku'         => $product->sku,
            'hit'         => 'test_hit',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('hit');
        $response->assertInvalid('hit');
    }

    public function test_a_product_with_invalid_type_of_active_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'content'     => $product->content,
            'sku'         => $product->sku,
            'active'      => 'test_active',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('active');
        $response->assertInvalid('active');
    }

    public function test_a_product_with_invalid_type_of_sort_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'content'     => $product->content,
            'sku'         => $product->sku,
            'sort'        => 'test_sort',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('sort');
        $response->assertInvalid('sort');
    }

    public function test_a_product_with_invalid_type_of_category_id_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'content'     => $product->content,
            'sku'         => $product->sku,
            'category_id' => 'test_category_id',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('category_id');
        $response->assertInvalid('category_id');
    }

    public function test_a_product_with_invalid_value_of_category_id_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'content'     => $product->content,
            'sku'         => $product->sku,
            'category_id' => 10,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('category_id');
        $response->assertInvalid('category_id');
    }

    public function test_a_product_with_invalid_type_of_tag_ids_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'content'     => $product->content,
            'sku'         => $product->sku,
            'tag_ids'     => 'test_tag_ids',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('tag_ids');
        $response->assertInvalid('tag_ids');
    }

    public function test_a_product_with_invalid_value_of_tag_ids_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'content'     => $product->content,
            'sku'         => $product->sku,
            'tag_ids'     => [10, 20],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('tag_ids');
        $response->assertInvalid('tag_ids');
    }

    public function test_a_product_with_invalid_type_of_color_ids_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'content'     => $product->content,
            'sku'         => $product->sku,
            'color_ids'   => 'test_color_ids',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('color_ids');
        $response->assertInvalid('color_ids');
    }

    public function test_a_product_with_invalid_value_of_color_ids_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'content'     => $product->content,
            'sku'         => $product->sku,
            'color_ids'   => [10, 20],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('color_ids');
        $response->assertInvalid('color_ids');
    }

    public function test_a_product_with_invalid_type_of_group_id_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'content'     => $product->content,
            'sku'         => $product->sku,
            'group_id'    => 'test_group_id',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('group_id');
        $response->assertInvalid('group_id');
    }

    public function test_a_product_with_invalid_value_of_group_id_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'  => $product->id,
            'title'       => $product->title,
            'description' => $product->description,
            'content'     => $product->content,
            'sku'         => $product->sku,
            'group_id'    => 10,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('group_id');
        $response->assertInvalid('group_id');
    }

    public function test_a_product_with_invalid_type_of_product_images_cannot_be_updated(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id'     => $product->id,
            'title'          => $product->title,
            'description'    => $product->description,
            'content'        => $product->content,
            'sku'            => $product->sku,
            'product_images' => 'test_product_images',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product_images');
        $response->assertInvalid('product_images');
    }

    public function test_a_product_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_product_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }

    public function test_a_product_index_can_be_refreshed_after_update(): void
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
        $product = Product::find(2);
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getShowUri($product->id));
        $this->assertFalse(Cache::has($keysCacheKey));
        $this->assertFalse(Cache::has($indexCacheKey));
    }

    public function test_a_product_show_by_id_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $shipping = $this->makePickupShipping();
        $payment = $this->makeCodPayment();
        $dataApi = [
            'cart'        => [
                ['id' => $product->id, 'qty' => 1],
            ],
            'shipping_id' => $shipping->id,
            'payment_id'  => $payment->id,
        ];
        $showByIdCacheKey = $this->getShowByIdCacheKey($product->id);
        $this->assertFalse(Cache::has($showByIdCacheKey));
        $responseApi = $this->postJson($this->getApiCartIndexUri(), $dataApi);
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($showByIdCacheKey));
        $data = [
            'product_id'  => $product->id,
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => $product->sku,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getShowUri($product->id));
        $this->assertFalse(Cache::has($showByIdCacheKey));
    }

    public function test_a_product_show_by_sku_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['active' => true]);
        $showByCodeCacheKey = $this->getShowBySkuCacheKey($product->sku);
        $this->assertFalse(Cache::has($showByCodeCacheKey));
        $responseApi = $this->getJson($this->getApiShowUri($product->sku));
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($showByCodeCacheKey));
        $data = [
            'product_id'  => $product->id,
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => $product->sku,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getShowUri($product->id));
        $this->assertFalse(Cache::has($showByCodeCacheKey));
    }

    public function test_a_product_show_by_sku_can_be_refreshed_after_update_sku(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['active' => true, 'sku' => 'test_product_before']);
        $showByCodeCacheKey = $this->getShowBySkuCacheKey($product->sku);
        $this->assertFalse(Cache::has($showByCodeCacheKey));
        $responseApi = $this->getJson($this->getApiShowUri($product->sku));
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($showByCodeCacheKey));
        $data = [
            'product_id'  => $product->id,
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product_after',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getShowUri($product->id));
        $this->assertFalse(Cache::has($showByCodeCacheKey));
    }

    public function test_a_product_prices_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(3)->create(['active' => true]);
        $pricesCacheKey = $this->getPricesCacheKey();
        $this->assertFalse(Cache::has($pricesCacheKey));
        $responseApi = $this->postJson($this->getApiFilterListUri());
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($pricesCacheKey));
        $product = Product::find(2);
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getShowUri($product->id));
        $this->assertFalse(Cache::has($pricesCacheKey));
    }

    public function test_a_product_tabs_can_be_refreshed_after_update(): void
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
        $product = Product::find(2);
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getShowUri($product->id));
        $this->assertFalse(Cache::has($keysCacheKey));
        $this->assertFalse(Cache::has($tabCacheKey));
    }

    public function test_a_product_relation_to_the_category_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $anotherCategory = Category::factory()->create();
        Product::factory()->create(['category_id' => $category->id]);
        Product::factory()->create(['category_id' => $anotherCategory->id]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
        ]);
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
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getShowUri($product->id));
        $this->assertFalse(Cache::has($categoryProductsCacheKey));
        $this->assertTrue(Cache::has($anotherCategoryProductsCacheKey));
    }

    public function test_a_product_relation_to_the_category_can_be_refreshed_after_update_relation(): void
    {
        $this->withoutExceptionHandling();
        $categoryBefore = Category::factory()->create();
        $categoryAfter = Category::factory()->create();
        $anotherCategory = Category::factory()->create();
        Product::factory()->create(['category_id' => $categoryBefore->id]);
        Product::factory()->create(['category_id' => $categoryAfter->id]);
        Product::factory()->create(['category_id' => $anotherCategory->id]);
        $product = Product::factory()->create([
            'category_id' => $categoryBefore->id,
        ]);
        $categoryBefore->getActiveProducts();
        $categoryAfter->getActiveProducts();
        $anotherCategory->getActiveProducts();
        $categoryBeforeProductsCacheKey = $this->getCategoryProductsCacheKey($categoryBefore->id);
        $categoryAfterProductsCacheKey = $this->getCategoryProductsCacheKey($categoryAfter->id);
        $anotherCategoryProductsCacheKey = $this->getCategoryProductsCacheKey($anotherCategory->id);
        $this->assertTrue(Cache::has($categoryBeforeProductsCacheKey));
        $this->assertTrue(Cache::has($categoryAfterProductsCacheKey));
        $this->assertTrue(Cache::has($anotherCategoryProductsCacheKey));
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
            'category_id' => $categoryAfter->id,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getShowUri($product->id));
        $this->assertFalse(Cache::has($categoryBeforeProductsCacheKey));
        $this->assertFalse(Cache::has($categoryAfterProductsCacheKey));
        $this->assertTrue(Cache::has($anotherCategoryProductsCacheKey));
    }

    public function test_a_product_relation_to_the_group_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        $group = Group::factory()->create();
        $anotherGroup = Group::factory()->create();
        Product::factory()->create(['group_id' => $group->id]);
        Product::factory()->create(['group_id' => $anotherGroup->id]);
        $product = Product::factory()->create([
            'group_id' => $group->id,
        ]);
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
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getShowUri($product->id));
        $this->assertFalse(Cache::has($groupProductsCacheKey));
        $this->assertTrue(Cache::has($anotherGroupProductsCacheKey));
    }

    public function test_a_product_relation_to_the_group_can_be_refreshed_after_update_relation(): void
    {
        $this->withoutExceptionHandling();
        $groupBefore = Group::factory()->create();
        $groupAfter = Group::factory()->create();
        $anotherGroup = Group::factory()->create();
        Product::factory()->create(['group_id' => $groupBefore->id]);
        Product::factory()->create(['group_id' => $groupAfter->id]);
        Product::factory()->create(['group_id' => $anotherGroup->id]);
        $product = Product::factory()->create([
            'group_id' => $groupBefore->id,
        ]);
        $groupBefore->getActiveProducts();
        $groupAfter->getActiveProducts();
        $anotherGroup->getActiveProducts();
        $groupBeforeProductsCacheKey = $this->getGroupProductsCacheKey($groupBefore->id);
        $groupAfterProductsCacheKey = $this->getGroupProductsCacheKey($groupAfter->id);
        $anotherGroupProductsCacheKey = $this->getGroupProductsCacheKey($anotherGroup->id);
        $this->assertTrue(Cache::has($groupBeforeProductsCacheKey));
        $this->assertTrue(Cache::has($groupAfterProductsCacheKey));
        $this->assertTrue(Cache::has($anotherGroupProductsCacheKey));
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
            'group_id'    => $groupAfter->id,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getShowUri($product->id));
        $this->assertFalse(Cache::has($groupBeforeProductsCacheKey));
        $this->assertFalse(Cache::has($groupAfterProductsCacheKey));
        $this->assertTrue(Cache::has($anotherGroupProductsCacheKey));
    }

    public function test_a_product_relation_to_the_banner_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        Banner::factory(2)->create();
        $product = Product::factory()->create();
        $anotherProduct = Product::factory()->create();
        $banner = Banner::factory()->create(['product_id' => $product->id]);
        $anotherBanner = Banner::factory()->create(['product_id' => $anotherProduct->id]);
        $banner->getProduct();
        $anotherBanner->getProduct();
        $bannerProductCacheKey = $this->getBannerProductCacheKey($banner->id);
        $anotherBannerProductCacheKey = $this->getBannerProductCacheKey($anotherBanner->id);
        $this->assertTrue(Cache::has($bannerProductCacheKey));
        $this->assertTrue(Cache::has($anotherBannerProductCacheKey));
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getShowUri($product->id));
        $this->assertFalse(Cache::has($bannerProductCacheKey));
        $this->assertTrue(Cache::has($anotherBannerProductCacheKey));
    }

    public function test_a_product_relation_to_the_product_review_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->create();
        $product = Product::factory()->create();
        $anotherProduct = Product::factory()->create();
        $productReview = ProductReview::factory()->create(['product_id' => $product->id]);
        $anotherProductReview = ProductReview::factory()->create(['product_id' => $anotherProduct->id]);
        $productReview->getProduct();
        $anotherProductReview->getProduct();
        $productReviewProductCacheKey = $this->getProductReviewProductCacheKey(
            $productReview->product_id,
            $productReview->user_id
        );
        $anotherProductReviewProductCacheKey = $this->getProductReviewProductCacheKey(
            $anotherProductReview->product_id,
            $anotherProductReview->user_id
        );
        $this->assertTrue(Cache::has($productReviewProductCacheKey));
        $this->assertTrue(Cache::has($anotherProductReviewProductCacheKey));
        $data = [
            'title'       => 'Test product',
            'description' => 'Test product description',
            'content'     => 'Test product content',
            'sku'         => 'test_product',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getShowUri($product->id));
        $this->assertFalse(Cache::has($productReviewProductCacheKey));
        $this->assertTrue(Cache::has($anotherProductReviewProductCacheKey));
    }
}
