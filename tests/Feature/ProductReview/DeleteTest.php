<?php

namespace Tests\Feature\ProductReview;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class DeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_review_can_be_deleted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($productReview->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_cannot_be_deleted_by_guest(): void
    {
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $response = $this->delete($this->getDeleteUri($productReview->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_product_review_cannot_be_deleted_by_user(): void
    {
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $response = $this->actingAsUser()->delete($this->getDeleteUri($productReview->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_product_review_with_invalid_type_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri('test'));
        $response->assertNotFound();
    }

    public function test_a_product_review_with_invalid_value_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri(10));
        $response->assertNotFound();
    }

    public function test_a_product_review_index_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(3)->create(['active' => true]);
        User::factory(3)->create();
        ProductReview::factory(3)->create(['active' => true]);
        $indexCacheKey = $this->getIndexCacheKey();
        $this->assertFalse(Cache::has($indexCacheKey));
        $responseApi = $this->getJson($this->getApiIndexUri());
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($indexCacheKey));
        $productReview = ProductReview::find(2);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($productReview->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($indexCacheKey));
    }

    public function test_a_product_review_show_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->create(['active' => true]);
        $user = User::factory()->create();
        $productReview = ProductReview::factory()->create(['active' => true]);
        $showCacheKey = $this->getShowCacheKey($productReview->product_id, $productReview->user_id);
        $this->assertFalse(Cache::has($showCacheKey));
        $responseApi = $this->actingAs($user)->getJson($this->getApiShowUri($productReview->product_id));
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($showCacheKey));
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($productReview->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($showCacheKey));
    }

    public function test_a_product_review_relation_to_the_product_can_be_refreshed_after_delete(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->create();
        $product = Product::factory()->create();
        $anotherProduct = Product::factory()->create();
        ProductReview::factory()->create(['product_id' => $product->id, 'active' => true]);
        ProductReview::factory()->create(['product_id' => $anotherProduct->id, 'active' => true]);
        $productReview = ProductReview::factory()->create([
            'product_id' => $product->id,
        ]);
        $product->getActiveProductReviews();
        $anotherProduct->getActiveProductReviews();
        $productReviewsCacheKey = $this->getProductReviewsCacheKey($product->id);
        $anotherProductReviewsCacheKey = $this->getProductReviewsCacheKey($anotherProduct->id);
        $this->assertTrue(Cache::has($productReviewsCacheKey));
        $this->assertTrue(Cache::has($anotherProductReviewsCacheKey));
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($productReview->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($productReviewsCacheKey));
        $this->assertTrue(Cache::has($anotherProductReviewsCacheKey));
    }
}
