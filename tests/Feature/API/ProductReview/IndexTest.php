<?php

namespace Tests\Feature\API\ProductReview;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use App\Services\Product\ProductReviewService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Mockery\MockInterface;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_review_index_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(3)->create();
        User::factory(3)->create();
        ProductReview::factory(10)->create(['active' => true]);
        $pageSize = 12;
        $page = 1;
        $productReviews = ProductReview::query()
            ->orderBy('id', 'desc')
            ->where('active', true)
            ->paginate($pageSize, page: $page);
        $jsonProductReviews = $productReviews->map(function ($productReview) {
            $product = $productReview->getProduct();
            return [
                'id'         => $productReview->id,
                'product_id' => $productReview->product_id,
                'product'    => [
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
                    'count_reviews'   => count($product->getActiveProductReviews()),
                    'average_rating'  => $product->getAverageRating(),
                ],
                'user_name'  => $productReview->user_name,
                'rating'     => $productReview->rating,
                'title'      => $productReview->title,
                'review'     => $productReview->review,
                'date_added' => date('d.m.Y', strtotime($productReview->created_at)),
            ];
        })->toArray();
        $response = $this->getJson($this->getIndexUri());
        $response->assertOk();
        $response->assertJson([
            'data' => $jsonProductReviews,
        ]);
    }

    public function test_a_product_review_index_with_empty_product_reviews_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->getJson($this->getIndexUri());
        $response->assertOk();
        $response->assertJson([
            'data' => [],
        ]);
    }

    public function test_a_product_review_index_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(3)->create();
        User::factory(3)->create();
        ProductReview::factory(10)->create(['active' => true]);
        $pageSize = 12;
        $page = 1;
        $productReviews = ProductReview::query()
            ->orderBy('id', 'desc')
            ->where('active', true)
            ->paginate($pageSize, page: $page);
        $response = $this->getJson($this->getIndexUri());
        $response->assertOk();
        $response->assertJson([
            'data' => $this->makeJsonProductReviews($productReviews),
        ]);
    }

    public function test_a_product_review_index_with_sort_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'title'  => 'Test product',
            'active' => true,
        ]);
        User::factory()->create();
        $productReview = ProductReview::factory()->create([
            'title'      => 'Test product review',
            'product_id' => $product->id,
            'active'     => true,
        ]);
        $productReview2 = ProductReview::factory()->create([
            'title'      => 'Test product review 2',
            'product_id' => $product->id,
            'active'     => true,
        ]);
        $productReview3 = ProductReview::factory()->create([
            'title'      => 'Test product review 3',
            'product_id' => $product->id,
            'active'     => true,
        ]);
        $response = $this->getJson($this->getIndexUri());
        $response->assertOk();
        $response->assertJson([
            'data' => [
                ['title' => $productReview3->title],
                ['title' => $productReview2->title],
                ['title' => $productReview->title],
            ],
        ]);
    }

    public function test_a_product_review_index_with_active_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create([
            'title'  => 'Test product',
            'active' => true,
        ]);
        User::factory()->create();
        $productReview = ProductReview::factory()->create([
            'title'      => 'Test product review',
            'product_id' => $product->id,
            'active'     => true,
        ]);
        $productReview2 = ProductReview::factory()->create([
            'title'      => 'Test product review 2',
            'product_id' => $product->id,
            'active'     => true,
        ]);
        $anotherProductReview = ProductReview::factory()->create([
            'title'      => 'Test another product review',
            'product_id' => $product->id,
            'active'     => false,
        ]);
        $response = $this->getJson($this->getIndexUri());
        $response->assertOk();
        $response->assertJsonFragment(['title' => $productReview->title]);
        $response->assertJsonFragment(['title' => $productReview2->title]);
        $response->assertJsonMissing(['title' => $anotherProductReview->title]);
    }

    public function test_a_product_review_index_can_be_cached(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(2)->create();
        User::factory(2)->create();
        ProductReview::factory(5)->create(['active' => true]);
        $pageSize = 12;
        $page = 1;
        $productReviews = ProductReview::query()
            ->orderBy('id', 'desc')
            ->where('active', true)
            ->paginate($pageSize, page: $page);
        $this->partialMock(ProductReviewService::class, function (MockInterface $mock) use ($productReviews) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('loadReviews')->once()->andReturn($productReviews);
        });
        $cacheKey = $this->getIndexCacheKey();
        $this->assertEmpty(Cache::get($cacheKey));
        $response = $this->getJson($this->getIndexUri());
        $response->assertOk();
        $this->assertEquals($productReviews, Cache::get($cacheKey));
        $response2 = $this->getJson($this->getIndexUri());
        $response2->assertOk();
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($cacheKey));
    }
}
