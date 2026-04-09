<?php

namespace Tests\Unit\Models;

use App\Http\Filters\ProductReviewFilter;
use App\Models\ProductReview;
use App\Models\Product;
use App\Models\User;
use App\Services\Product\ProductReviewService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ProductReviewTest extends TestCase
{
    use RefreshDatabase;

    private function getProductCacheKey(int $productId, int $userId): string
    {
        return "product_review:product:{$productId}:{$userId}";
    }

    public function test_a_product_review_is_model(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $productReview = ProductReview::factory()->create([
            'product_id' => $product->id,
            'user_id'    => $user->id,
        ]);
        $this->assertInstanceOf(ProductReview::class, $productReview);
    }

    public function test_a_product_review_can_get_service(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $productReview = ProductReview::factory()->create([
            'product_id' => $product->id,
            'user_id'    => $user->id,
        ]);
        $productReviewService = $productReview->getService();
        $this->assertInstanceOf(ProductReviewService::class, $productReviewService);
    }

    public function test_a_product_review_can_get_empty_service(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $productReview = ProductReview::factory()->create([
            'product_id' => $product->id,
            'user_id'    => $user->id,
        ]);
        $productReviewService = $productReview->getEmptyService();
        $this->assertInstanceOf(ProductReviewService::class, $productReviewService);
    }

    public function test_a_model_product_review_can_get_filter(): void
    {
        $productReviewFilter = ProductReview::getFilter([
            'page'     => 1,
            'per_page' => 10,
            'sort'     => 'id',
            'order'    => 'desc',
        ]);
        $this->assertInstanceOf(ProductReviewFilter::class, $productReviewFilter);
    }

    public function test_a_product_review_has_product(): void
    {
        User::factory()->create();
        $createdProduct = Product::factory()->create();
        $product = Product::find($createdProduct->id);
        $productReview = ProductReview::factory()->create(['product_id' => $product->id]);
        $this->assertEquals($product, $productReview->product);
        $this->assertInstanceOf(Product::class, $productReview->product);
    }

    public function test_a_product_review_can_get_product(): void
    {
        User::factory()->create();
        $createdProduct = Product::factory()->create();
        $product = Product::find($createdProduct->id);
        $productReview = ProductReview::factory()->create(['product_id' => $product->id]);
        $this->assertEquals($product, $productReview->getProduct());
        $this->assertInstanceOf(Product::class, $productReview->getProduct());
    }

    public function test_a_product_review_product_can_be_cached(): void
    {
        $user = User::factory()->create();
        $createdProduct = Product::factory()->create();
        $product = Product::find($createdProduct->id);
        $productReview = ProductReview::factory()->create(['product_id' => $product->id]);
        $cacheKey = $this->getProductCacheKey($product->id, $user->id);
        $this->assertEmpty(Cache::get($cacheKey));
        $productReview->getProduct();
        $this->assertEquals($product, Cache::get($cacheKey));
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($cacheKey));
    }

    public function test_a_product_review_has_user(): void
    {
        $createdUser = User::factory()->create();
        $user = User::find($createdUser->id);
        Product::factory()->create();
        $productReview = ProductReview::factory()->create(['user_id' => $user->id]);
        $this->assertEquals($user, $productReview->user);
        $this->assertInstanceOf(User::class, $productReview->user);
    }
}
