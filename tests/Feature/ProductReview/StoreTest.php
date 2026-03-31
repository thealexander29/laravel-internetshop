<?php

namespace Tests\Feature\ProductReview;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_review_can_be_stored_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $productReview = ProductReview::query()->first();
        $this->assertEquals($data['product_id'], $productReview->product_id);
        $this->assertEquals($data['user_name'], $productReview->user_name);
        $this->assertEquals($data['rating'], $productReview->rating);
        $this->assertEquals($data['title'], $productReview->title);
        $this->assertEquals($data['review'], $productReview->review);
    }

    public function test_a_product_review_cannot_be_stored_by_guest(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_cannot_be_stored_by_user(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAsUser()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_full_data_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
            'active'     => true,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $productReview = ProductReview::query()->first();
        $this->assertEquals($data['product_id'], $productReview->product_id);
        $this->assertEquals($data['user_name'], $productReview->user_name);
        $this->assertEquals($data['rating'], $productReview->rating);
        $this->assertEquals($data['title'], $productReview->title);
        $this->assertEquals($data['review'], $productReview->review);
        $this->assertEquals($data['active'], $productReview->active);
    }

    public function test_a_product_review_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsAdmin()->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors([
            'product_id',
            'user_name',
            'rating',
            'title',
            'review',
        ]);
        $response->assertInvalid('product_id');
        $response->assertInvalid('user_name');
        $response->assertInvalid('rating');
        $response->assertInvalid('title');
        $response->assertInvalid('review');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_empty_product_id_cannot_be_stored(): void
    {
        $data = [
            'product_id' => '',
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => '',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product_id');
        $response->assertInvalid('product_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_invalid_type_of_product_id_cannot_be_stored(): void
    {
        $data = [
            'product_id' => 'test_product_id',
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => '',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product_id');
        $response->assertInvalid('product_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_invalid_value_of_product_id_cannot_be_stored(): void
    {
        $data = [
            'product_id' => 10,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => '',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product_id');
        $response->assertInvalid('product_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_empty_user_name_cannot_be_stored(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => '',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('user_name');
        $response->assertInvalid('user_name');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_invalid_type_of_user_name_cannot_be_stored(): void
    {

        $product = Product::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 123,
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('user_name');
        $response->assertInvalid('user_name');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_empty_rating_cannot_be_stored(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => '',
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('rating');
        $response->assertInvalid('rating');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_invalid_type_of_rating_cannot_be_stored(): void
    {

        $product = Product::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 'test_rating',
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('rating');
        $response->assertInvalid('rating');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_invalid_value_of_rating_cannot_be_stored(): void
    {

        $product = Product::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 100,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('rating');
        $response->assertInvalid('rating');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_empty_title_cannot_be_stored(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => '',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_invalid_type_of_title_cannot_be_stored(): void
    {

        $product = Product::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 123,
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_empty_review_cannot_be_stored(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => '',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('review');
        $response->assertInvalid('review');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_invalid_type_of_review_cannot_be_stored(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('review');
        $response->assertInvalid('review');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_invalid_type_of_active_cannot_be_stored(): void
    {
        $product = Product::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 123,
            'active'     => 'test_active',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('active');
        $response->assertInvalid('active');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_index_can_be_refreshed_after_store(): void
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
        $data = [
            'product_id' => 1,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($indexCacheKey));
    }

    public function test_a_product_review_relation_to_the_product_can_be_refreshed_after_store(): void
    {
        $this->withoutExceptionHandling();
        User::factory()->create();
        $product = Product::factory()->create();
        $anotherProduct = Product::factory()->create();
        ProductReview::factory()->create(['product_id' => $product->id, 'active' => true]);
        ProductReview::factory()->create(['product_id' => $anotherProduct->id, 'active' => true]);
        $product->getActiveProductReviews();
        $anotherProduct->getActiveProductReviews();
        $productReviewsCacheKey = $this->getProductReviewsCacheKey($product->id);
        $anotherProductReviewsCacheKey = $this->getProductReviewsCacheKey($anotherProduct->id);
        $this->assertTrue(Cache::has($productReviewsCacheKey));
        $this->assertTrue(Cache::has($anotherProductReviewsCacheKey));
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($productReviewsCacheKey));
        $this->assertTrue(Cache::has($anotherProductReviewsCacheKey));
    }
}
