<?php

namespace Tests\Feature\API\ProductReview;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use App\Services\Product\ProductReviewService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Mockery\MockInterface;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_review_show_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->create();
        $user = User::factory()->create();
        ProductReview::factory()->create([
            'user_id' => $user->id,
            'active'  => true,
            ]);
        $productReview = ProductReview::query()->find(1);
        $product = $productReview->getProduct();
        $jsonProductReview = [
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
        $response = $this->actingAs($user)->getJson($this->getShowUri($productReview->product_id));
        $response->assertOk();
        $response->assertExactJson([
            'data' => $jsonProductReview,
        ]);
    }

    public function test_a_product_review_show_cannot_be_viewed_by_guest(): void
    {
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create([
            'active' => true,
        ]);
        $response = $this->getJson($this->getShowUri($productReview->product_id));
        $response->assertUnauthorized();
    }

    public function test_a_product_review_show_cannot_be_viewed_by_not_verified_user(): void
    {
        Product::factory()->create();
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);
        $productReview = ProductReview::factory()->create([
            'user_id' => $user->id,
            'active'  => true,
        ]);
        $response = $this->actingAs($user)->getJson($this->getShowUri($productReview->product_id));
        $response->assertForbidden();
    }

    public function test_a_product_review_show_with_empty_product_review_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->getJson($this->getShowUri($product->id));
        $response->assertOk();
        $response->assertJsonFragment(['message' => 'Вы еще не оставляли отзыв на данный товар']);
        $response->assertJsonFragment(['data' => []]);
    }

    public function test_a_product_review_show_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create();
        $product = Product::factory()->create();
        $user = User::factory()->create();
        ProductReview::factory()->create([
            'product_id' => $product->id,
            'user_id'    => $user->id,
            'active'     => true,
        ]);
        $productReview = ProductReview::query()->find(1);
        $response = $this->actingAs($user)->getJson($this->getShowUri($productReview->product_id));
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonProductReview($productReview),
        ]);
    }

    public function test_a_product_review_show_with_invalid_type_of_product_id_cannot_be_viewed(): void
    {
        Product::factory()->create();
        $user = User::factory()->create();
        ProductReview::factory()->create([
            'user_id' => $user->id,
            'active'  => true,
        ]);
        $response = $this->actingAs($user)->getJson($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_product_review_show_with_invalid_value_of_product_id_cannot_be_viewed(): void
    {
        Product::factory()->create();
        $user = User::factory()->create();
        ProductReview::factory()->create([
            'user_id' => $user->id,
            'active'  => true,
        ]);
        $response = $this->actingAs($user)->getJson($this->getShowUri(10));
        $response->assertNotFound();
    }

    public function test_a_product_review_show_can_be_cached(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->create();
        $user = User::factory()->create();
        ProductReview::factory()->create([
            'user_id' => $user->id,
            'active'  => true,
        ]);
        $productReview = ProductReview::query()->find(1);
        $this->partialMock(ProductReviewService::class, function (MockInterface $mock) use ($productReview) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('loadProductReviewByProductAndUser')->once()->andReturn($productReview);
        });
        $cacheKey = $this->getShowCacheKey($productReview->product_id, $productReview->user_id);
        $this->assertEmpty(Cache::get($cacheKey));
        $response = $this->actingAs($user)->getJson($this->getShowUri($productReview->product_id));
        $response->assertOk();
        $this->assertEquals($productReview, Cache::get($cacheKey));
        $response2 = $this->actingAs($user)->getJson($this->getShowUri($productReview->product_id));
        $response2->assertOk();
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($cacheKey));
    }
}
