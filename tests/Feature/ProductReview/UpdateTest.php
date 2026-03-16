<?php

namespace Tests\Feature\ProductReview;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_review_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $data = [
            'user_name' => 'Test user name',
            'rating'    => 5,
            'title'     => 'Test product review',
            'review'    => 'Test product review review',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($productReview->id), $data);
        $response->assertRedirect($this->getShowUri($productReview->id));
        $updatedProductReview = ProductReview::query()->find($productReview->id);
        $this->assertEquals($productReview->id, $updatedProductReview->id);
        $this->assertEquals($data['user_name'], $updatedProductReview->user_name);
        $this->assertEquals($data['rating'], $updatedProductReview->rating);
        $this->assertEquals($data['title'], $updatedProductReview->title);
        $this->assertEquals($data['review'], $updatedProductReview->review);
    }

    public function test_a_product_review_cannot_be_updated_by_guest(): void
    {
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $data = [
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
        ];
        $response = $this->patch($this->getUpdateUri($productReview->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_product_review_cannot_be_updated_by_user(): void
    {
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $data = [
            'user_name' => 'Test user name',
            'rating'    => 5,
            'title'     => 'Test product review',
            'review'    => 'Test product review review',
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($productReview->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_product_review_with_full_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $data = [
            'user_name' => 'Test user name',
            'rating'    => 5,
            'title'     => 'Test product review',
            'review'    => 'Test product review review',
            'active'    => true,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($productReview->id), $data);
        $response->assertRedirect($this->getShowUri($productReview->id));
        $updatedProductReview = ProductReview::query()->find($productReview->id);
        $this->assertEquals($productReview->id, $updatedProductReview->id);
        $this->assertEquals($data['user_name'], $updatedProductReview->user_name);
        $this->assertEquals($data['rating'], $updatedProductReview->rating);
        $this->assertEquals($data['title'], $updatedProductReview->title);
        $this->assertEquals($data['review'], $updatedProductReview->review);
        $this->assertEquals($data['active'], $updatedProductReview->active);
    }

    public function test_a_product_review_with_clear_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create([
            'user_name'  => 'Test user name',
            'rating'     => 5,
            'title'      => 'Test product review',
            'review'     => 'Test product review review',
            'active'     => true,
        ]);
        $this->assertNotEmpty($productReview->active);
        $data = [
            'user_name' => $productReview->user_name,
            'rating'    => $productReview->rating,
            'title'     => $productReview->title,
            'review'    => $productReview->review,
            'active'    => null,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($productReview->id), $data);
        $response->assertRedirect($this->getShowUri($productReview->id));
        $updatedProductReview = ProductReview::query()->find($productReview->id);
        $this->assertEquals($productReview->id, $updatedProductReview->id);
        $this->assertEmpty($updatedProductReview->active);
    }

    public function test_a_product_review_with_empty_data_cannot_be_updated(): void
    {
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($productReview->id));
        $response->assertRedirectBackWithErrors([
            'user_name',
            'rating',
            'title',
            'review',
        ]);
        $response->assertInvalid('user_name');
        $response->assertInvalid('rating');
        $response->assertInvalid('title');
        $response->assertInvalid('review');
    }

    public function test_a_product_review_with_empty_user_name_cannot_be_updated(): void
    {
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $data = [
            'user_name' => '',
            'rating'    => $productReview->rating,
            'title'     => $productReview->title,
            'review'    => $productReview->review,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($productReview->id), $data);
        $response->assertRedirectBackWithErrors('user_name');
        $response->assertInvalid('user_name');
    }

    public function test_a_product_review_with_invalid_type_of_user_name_cannot_be_updated(): void
    {
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $data = [
            'user_name' => 123,
            'rating'    => $productReview->rating,
            'title'     => $productReview->title,
            'review'    => $productReview->review,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($productReview->id), $data);
        $response->assertRedirectBackWithErrors('user_name');
        $response->assertInvalid('user_name');
    }

    public function test_a_product_review_with_empty_rating_cannot_be_updated(): void
    {
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $data = [
            'user_name' => $productReview->user_name,
            'rating'    => '',
            'title'     => $productReview->title,
            'review'    => $productReview->review,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($productReview->id), $data);
        $response->assertRedirectBackWithErrors('rating');
        $response->assertInvalid('rating');
    }

    public function test_a_product_review_with_invalid_type_of_rating_cannot_be_updated(): void
    {
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $data = [
            'user_name' => $productReview->user_name,
            'rating'    => 'test_rating',
            'title'     => $productReview->title,
            'review'    => $productReview->review,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($productReview->id), $data);
        $response->assertRedirectBackWithErrors('rating');
        $response->assertInvalid('rating');
    }

    public function test_a_product_review_with_invalid_value_of_rating_cannot_be_updated(): void
    {
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $data = [
            'user_name' => $productReview->user_name,
            'rating'    => 100,
            'title'     => $productReview->title,
            'review'    => $productReview->review,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($productReview->id), $data);
        $response->assertRedirectBackWithErrors('rating');
        $response->assertInvalid('rating');
    }

    public function test_a_product_review_with_empty_title_cannot_be_updated(): void
    {
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $data = [
            'user_name' => $productReview->user_name,
            'rating'    => $productReview->rating,
            'title'     => '',
            'review'    => $productReview->review,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($productReview->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_product_review_with_invalid_type_of_title_cannot_be_updated(): void
    {
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $data = [
            'user_name' => $productReview->user_name,
            'rating'    => $productReview->rating,
            'title'     => 123,
            'review'    => $productReview->review,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($productReview->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_product_review_with_empty_review_cannot_be_updated(): void
    {
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $data = [
            'user_name' => $productReview->user_name,
            'rating'    => $productReview->rating,
            'title'     => $productReview->title,
            'review'    => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($productReview->id), $data);
        $response->assertRedirectBackWithErrors('review');
        $response->assertInvalid('review');
    }

    public function test_a_product_review_with_invalid_type_of_review_cannot_be_updated(): void
    {
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $data = [
            'user_name' => $productReview->user_name,
            'rating'    => $productReview->rating,
            'title'     => $productReview->title,
            'review'    => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($productReview->id), $data);
        $response->assertRedirectBackWithErrors('review');
        $response->assertInvalid('review');
    }

    public function test_a_product_review_with_invalid_type_of_active_cannot_be_updated(): void
    {
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $data = [
            'user_name' => $productReview->user_name,
            'rating'    => $productReview->rating,
            'title'     => $productReview->title,
            'review'    => $productReview->review,
            'active'    => 'test_active',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($productReview->id), $data);
        $response->assertRedirectBackWithErrors('active');
        $response->assertInvalid('active');
    }

    public function test_a_product_review_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'user_name' => 'Test user name',
            'rating'    => 5,
            'title'     => 'Test product review',
            'review'    => 'Test product review review',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_product_review_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'user_name' => 'Test user name',
            'rating'    => 5,
            'title'     => 'Test product review',
            'review'    => 'Test product review review',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }
}
