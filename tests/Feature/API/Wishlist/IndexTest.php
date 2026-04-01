<?php

namespace Tests\Feature\API\Wishlist;

use App\Models\Payment;
use App\Models\Product;
use App\Models\Shipping;
use App\Services\BaseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_wishlist_index_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $createdProduct = Product::factory()->create(['active' => true]);
        $product = Product::find($createdProduct->id);
        $jsonWishlist = [
            'wishlist' => [
                [
                    'product' => [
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
                        'category'        => null,
                        'product_images'  => [],
                        'group_products'  => [],
                        'tags'            => [],
                        'reviews'         => [],
                        'count_reviews'   => 0,
                        'average_rating'  => $product->getAverageRating(),
                    ],
                ],
            ],
        ];
        $data = [
            'wishlist' => [
                ['id' => $product->id],
            ],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $jsonWishlist,
        ]);
    }

    public function test_a_wishlist_index_with_full_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['active' => true]);
        $product2 = Product::factory()->create(['active' => true]);
        $product3 = Product::factory()->create(['active' => true]);
        $wishlist = [
            ['id' => $product->id],
            ['id' => $product2->id],
            ['id' => $product3->id],
        ];
        $data = [
            'wishlist' => $wishlist,
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonWishlist($data),
        ]);
    }

    public function test_a_wishlist_index_with_empty_data_cannot_be_viewed(): void
    {
        $response = $this->postJson($this->getIndexUri());
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'wishlist',
        ]);
    }

    public function test_a_wishlist_index_with_empty_wishlist_cannot_be_viewed(): void
    {
        $data = [
            'wishlist' => [],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'wishlist',
        ]);
    }

    public function test_a_wishlist_index_with_invalid_type_of_wishlist_cannot_be_viewed(): void
    {
        $data = [
            'wishlist' => 'test_wishlist',
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'wishlist',
        ]);
    }

    public function test_a_wishlist_index_with_not_available_wishlist_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'wishlist' => ['test_wishlist'],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonEmptyWishlist(),
        ]);
    }

    public function test_a_wishlist_index_with_empty_wishlist_item_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'wishlist' => [['id' => 10, 'qty' => 1]],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonEmptyWishlist(),
        ]);
    }

    public function test_a_wishlist_index_with_not_active_wishlist_item_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['active' => false]);
        $data = [
            'wishlist' => [['id' => $product->id, 'qty' => 1]],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonEmptyWishlist(),
        ]);
    }

    public function test_a_wishlist_index_can_be_cached(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'price'     => 100,
            'old_price' => 120,
            'count'     => 5,
            'active'    => true,
        ]);
        $product2 = Product::factory()->create([
            'price'     => 200,
            'old_price' => 2500,
            'count'     => 5,
            'active'    => true,
        ]);
        $wishlist = [
            ['id' => $product->id,  'qty' => 1],
            ['id' => $product2->id, 'qty' => 2],
        ];
        $data = [
            'wishlist' => $wishlist,
        ];
        $productShowByIdCacheKey = $this->getProductShowByIdCacheKey($product->id);
        $product2ShowByIdCacheKey = $this->getProductShowByIdCacheKey($product2->id);
        $this->assertEmpty(Cache::get($productShowByIdCacheKey));
        $this->assertEmpty(Cache::get($product2ShowByIdCacheKey));
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $this->assertNotEmpty(Cache::get($productShowByIdCacheKey));
        $this->assertNotEmpty(Cache::get($product2ShowByIdCacheKey));
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($productShowByIdCacheKey));
        $this->assertEmpty(Cache::get($product2ShowByIdCacheKey));
    }
}
