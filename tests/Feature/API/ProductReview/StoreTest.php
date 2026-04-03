<?php

namespace Tests\Feature\API\ProductReview;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_review_can_be_stored_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        $createdProduct = Product::factory()->create();
        $product = Product::find($createdProduct->id);
        $user = User::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $productReview = ProductReview::query()->first();
        $this->assertEquals($data['product_id'], $productReview->product_id);
        $this->assertEquals($data['user_name'], $productReview->user_name);
        $this->assertEquals($data['rating'], $productReview->rating);
        $this->assertEquals($data['title'], $productReview->title);
        $this->assertEquals($data['review'], $productReview->review);
        $response->assertExactJson([
            'data' => [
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
            ],
        ]);
    }

    public function test_a_product_review_can_be_stored_by_guest(): void
    {
        $product = Product::factory()->create();
        User::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->postJson($this->getStoreUri(), $data);
        $response->assertUnauthorized();
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_can_be_stored_by_not_verified_user(): void
    {
        $product = Product::factory()->create();
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_relations_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create();
        $createdProduct = Product::factory()->create();
        $product = Product::find($createdProduct->id);
        $user = User::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $productReview = ProductReview::query()->first();
        $response->assertExactJson([
            'data' => $this->makeJsonProductReview($productReview),
        ]);
    }

    public function test_a_product_review_can_be_updated_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create();
        $anotherProduct = Product::factory()->create();
        $user = User::factory()->create();
        $productReview = ProductReview::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'active'     => true,
        ]);
        $data = [
            'product_review_id' => $productReview->id,
            'product_id'        => $anotherProduct->id,
            'user_name'         => 'Test user name',
            'rating'            => 5,
            'title'             => 'Test product review',
            'review'            => 'Test product review review',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertOk();
        $updatedProductReview = ProductReview::query()->find($productReview->id);
        $this->assertEquals($productReview->id, $updatedProductReview->id);
        $this->assertEquals($product->id, $updatedProductReview->product_id);
        $this->assertEquals($user->id, $updatedProductReview->user_id);
        $this->assertEquals($data['user_name'], $updatedProductReview->user_name);
        $this->assertEquals($data['rating'], $updatedProductReview->rating);
        $this->assertEquals($data['title'], $updatedProductReview->title);
        $this->assertEquals($data['review'], $updatedProductReview->review);
        $this->assertEquals(0, $updatedProductReview->active);
        $response->assertExactJson([
            'data' => $this->makeJsonProductReview($updatedProductReview),
        ]);
    }

    public function test_a_product_review_with_product_review_id_can_be_stored_by_another_user(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create();
        $anotherProduct = Product::factory()->create();
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $productReview = ProductReview::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'active'     => true,
        ]);
        $data = [
            'product_review_id' => $productReview->id,
            'product_id'        => $anotherProduct->id,
            'user_name'         => 'Test user name',
            'rating'            => 5,
            'title'             => 'Test product review',
            'review'            => 'Test product review review',
        ];
        $response = $this->actingAs($anotherUser)->postJson($this->getStoreUri(), $data);
        $response->assertCreated();
    }

    public function test_a_product_review_with_empty_data_cannot_be_stored(): void
    {
        Product::factory()->create();
        $user = User::factory()->create();
        $response = $this->actingAs($user)->postJson($this->getStoreUri());
        $response->assertUnprocessable();
        $response->assertInvalid('product_id');
        $response->assertInvalid('user_name');
        $response->assertInvalid('rating');
        $response->assertInvalid('title');
        $response->assertInvalid('review');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_invalid_type_of_product_review_id_cannot_be_stored(): void
    {
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $data = [
            'product_review_id' => 'test_product_id',
            'product_id'        => $product->id,
            'user_name'         => 'Test user name',
            'rating'            => 5,
            'title'             => 'Test product review',
            'review'            => 'Test product review review',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertInvalid('product_review_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_invalid_value_of_product_review_id_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $data = [
            'product_review_id' => 10,
            'product_id'        => $product->id,
            'user_name'         => 'Test user name',
            'rating'            => 5,
            'title'             => 'Test product review',
            'review'            => 'Test product review review',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertCreated();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $productReview = ProductReview::query()->first();
        $this->assertEquals($data['product_id'], $productReview->product_id);
        $this->assertEquals($data['user_name'], $productReview->user_name);
        $this->assertEquals($data['rating'], $productReview->rating);
        $this->assertEquals($data['title'], $productReview->title);
        $this->assertEquals($data['review'], $productReview->review);
    }

    public function test_a_product_review_with_empty_product_id_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $data = [
            'product_id' => '',
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('product_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_invalid_type_of_product_id_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $data = [
            'product_id' => 'test_product_id',
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('product_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_invalid_value_of_product_id_cannot_be_stored(): void
    {
        $user = User::factory()->create();
        $data = [
            'product_id' => 10,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('product_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_empty_user_name_cannot_be_stored(): void
    {
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => '',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('user_name');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_invalid_type_of_user_name_cannot_be_stored(): void
    {
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 123,
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('user_name');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_empty_rating_cannot_be_stored(): void
    {
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => '',
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('rating');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_invalid_type_of_rating_cannot_be_stored(): void
    {
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 'test_rating',
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('rating');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_invalid_value_of_rating_cannot_be_stored(): void
    {
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 100,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('rating');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_empty_title_cannot_be_stored(): void
    {
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => '',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_invalid_type_of_title_cannot_be_stored(): void
    {
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 123,
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_empty_review_cannot_be_stored(): void
    {
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => '',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('review');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_with_invalid_type_of_review_cannot_be_stored(): void
    {
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 123,
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('review');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_review_index_can_be_refreshed_after_store(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create(['active' => true]);
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        ProductReview::factory()->create([
            'user_id'    => $anotherUser->id,
            'product_id' => $product->id,
            'active'     => true,
        ]);
        $indexCacheKey = $this->getIndexCacheKey();
        $this->assertFalse(Cache::has($indexCacheKey));
        $response = $this->getJson($this->getIndexUri());
        $response->assertOk();
        $this->assertTrue(Cache::has($indexCacheKey));
        $data = [
            'product_id' => $product->id,
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertCreated();
        $this->assertFalse(Cache::has($indexCacheKey));
    }

    public function test_a_product_review_index_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $product = Product::factory()->create(['active' => true]);
        ProductReview::factory(3)->create(['active' => true]);
        $indexCacheKey = $this->getIndexCacheKey();
        $this->assertFalse(Cache::has($indexCacheKey));
        $response = $this->getJson($this->getIndexUri());
        $response->assertOk();
        $this->assertTrue(Cache::has($indexCacheKey));
        $productReview = ProductReview::find(2);
        $data = [
            'product_review_id' => $productReview->id,
            'product_id'        => $product->id,
            'user_name'         => 'Test user name',
            'rating'            => 5,
            'title'             => 'Test product review',
            'review'            => 'Test product review review',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertOk();
        $this->assertFalse(Cache::has($indexCacheKey));
    }

    public function test_a_product_review_show_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $product = Product::factory()->create(['active' => true]);
        $productReview = ProductReview::factory()->create(['active' => true]);
        $showCacheKey = $this->getShowCacheKey($productReview->product_id, $productReview->user_id);
        $this->assertFalse(Cache::has($showCacheKey));
        $response = $this->actingAs($user)->getJson($this->getShowUri($productReview->product_id));
        $response->assertOk();
        $this->assertTrue(Cache::has($showCacheKey));
        $data = [
            'product_review_id' => $productReview->id,
            'product_id'        => $product->id,
            'user_name'         => 'Test user name',
            'rating'            => 5,
            'title'             => 'Test product review',
            'review'            => 'Test product review review',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertOk();
        $this->assertFalse(Cache::has($showCacheKey));
    }

    public function test_a_product_review_relation_to_the_product_can_be_rewritten_after_update(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $anotherProduct = Product::factory()->create();
        ProductReview::factory()->create(['product_id' => $product->id, 'active' => true]);
        ProductReview::factory()->create(['product_id' => $anotherProduct->id, 'active' => true]);
        $productReview = ProductReview::factory()->create([
            'product_id' => $product->id,
            'active'     => true,
        ]);
        $anotherProductReview = ProductReview::factory()->create([
            'product_id' => $anotherProduct->id,
            'active'     => true,
        ]);
        $product->getActiveProductReviews();
        $anotherProduct->getActiveProductReviews();
        $productReviewsCacheKey = $this->getProductReviewsCacheKey($product->id);
        $anotherProductReviewsCacheKey = $this->getProductReviewsCacheKey($anotherProduct->id);
        $cacheProductReviewsBefore = Cache::get($productReviewsCacheKey);
        $cacheAnotherProductReviewsBefore = Cache::get($anotherProductReviewsCacheKey);
        $this->assertNotEmpty($cacheProductReviewsBefore->find($productReview->id));
        $this->assertNotEmpty($cacheAnotherProductReviewsBefore->find($anotherProductReview->id));
        $data = [
            'product_review_id' => $productReview->id,
            'product_id'        => $product->id,
            'user_name'         => 'Test user name',
            'rating'            => 5,
            'title'             => 'Test product review',
            'review'            => 'Test product review review',
        ];
        $response = $this->actingAs($user)->postJson($this->getStoreUri(), $data);
        $response->assertOk();
        $cacheProductReviewsAfter = Cache::get($productReviewsCacheKey);
        $cacheAnotherProductReviewsAfter = Cache::get($anotherProductReviewsCacheKey);
        $this->assertEmpty($cacheProductReviewsAfter->find($productReview->id));
        $this->assertNotEmpty($cacheAnotherProductReviewsAfter->find($anotherProductReview->id));
    }
}
