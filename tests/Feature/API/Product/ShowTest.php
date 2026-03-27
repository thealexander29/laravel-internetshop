<?php

namespace API\Product;

use App\Models\Category;
use App\Models\Color;
use App\Models\Group;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Tag;
use App\Services\Product\ProductService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Mockery\MockInterface;
use Tests\Feature\API\Product\TestCase;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_show_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->create(['active' => true]);
        $product = Product::query()->find(1);
        $jsonProduct = [
            'id'              => $product->id,
            'title'           => $product->title,
            'description'     => $product->description,
            'content'         => $product->content,
            'sku'             => $product->sku,
            'image_url'       => $product->imageUrl,
            'price'           => $product->price,
            'print_price'     => $product->printPrice,
            'old_price'       => $product->old_price,
            'print_old_price' => $product->printOldPrice,
            'count'           => $product->count,
            'new'             => $product->new,
            'hit'             => $product->hit,
            'sale'            => $product->sale,
            'print_sale'      => $product->printSale,
            'active'          => $product->active,
            'category'        => $this->makeJsonCategory($product->getCategory()),
            'product_images'  => [],
            'group_products'  => [],
            'tags'            => [],
            'reviews'         => [],
            'count_reviews'   => 0,
            'average_rating'  => $product->getAverageRating(),
        ];
        $response = $this->getJson($this->getShowUri($product->sku));
        $response->assertOk();
        $response->assertExactJson([
            'data' => $jsonProduct,
        ]);
    }

    public function test_a_product_show_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create(['active' => true]);
        $group = Group::factory()->create();
        $createdProduct = Product::factory()->create([
            'category_id' => $category->id,
            'group_id'    => $group->id,
            'active'      => true,
        ]);
        $tags = Tag::factory(2)->create();
        $tagsIds = $tags->pluck('id')->toArray();
        $createdProduct->tags()->attach($tagsIds);
        $colors = Color::factory(2)->create();
        $colorIds = $colors->pluck('id')->toArray();
        $createdProduct->colors()->attach($colorIds);
        ProductImage::factory(2)->create([
            'product_id' => $createdProduct->id,
        ]);
        $product = Product::query()->first();
        $response = $this->getJson($this->getShowUri($product->sku));
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonShowProduct($product),
        ]);
    }

    public function test_a_product_show_with_not_available_active_cannot_be_viewed(): void
    {
        $product = Product::factory()->create([
            'sku'   => 'test_sku',
            'active' => false,
        ]);
        $response = $this->getJson($this->getShowUri($product->sku));
        $response->assertNotFound();
    }

    public function test_a_product_show_with_invalid_value_of_sku_cannot_be_viewed(): void
    {
        Product::factory()->create([
            'sku'   => 'test_sku',
            'active' => true,
        ]);
        $response = $this->getJson($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_product_show_can_be_cached(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create(['active' => true]);
        $group = Group::factory()->create();
        $createdProduct = Product::factory()->create([
            'category_id' => $category->id,
            'group_id'    => $group->id,
            'active'      => true,
        ]);
        $tags = Tag::factory(2)->create();
        $tagsIds = $tags->pluck('id')->toArray();
        $createdProduct->tags()->attach($tagsIds);
        $colors = Color::factory(2)->create();
        $colorIds = $colors->pluck('id')->toArray();
        $createdProduct->colors()->attach($colorIds);
        ProductImage::factory(2)->create([
            'product_id' => $createdProduct->id,
        ]);
        $product = Product::query()->first();
        $this->partialMock(ProductService::class, function (MockInterface $mock) use ($product) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('loadProductBySku')->once()->andReturn($product);
        });
        $cacheKey = $this->getShowBySkuCacheKey($product->sku);
        $this->assertEmpty(Cache::get($cacheKey));
        $response = $this->getJson($this->getShowUri($product->sku));
        $response->assertOk();
        $this->assertEquals($product, Cache::get($cacheKey));
        $response2 = $this->getJson($this->getShowUri($product->sku));
        $response2->assertOk();
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($cacheKey));
    }
}
