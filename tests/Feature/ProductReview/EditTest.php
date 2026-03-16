<?php

namespace Tests\Feature\ProductReview;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EditTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_review_can_be_edited_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $product = Product::factory()->create();
        $user = User::factory()->create();
        $productReview = ProductReview::factory()->create([
            'product_id' => $product->id,
            'user_id'    => $user->id,
        ]);
        $response = $this->actingAsAdmin()->get($this->getEditUri($productReview->id));
        $response->assertOk();
        $response->assertViewIs('product_review.edit');
        $response->assertViewHas('productReview', $productReview);
        $response->assertSeeText('Редактировать отзыв на продукт');
        $response->assertSeeHtml($this->getUpdateUri($productReview->id));
        $response->assertSeeHtml('Редактировать');
        $response->assertSeeHtml('rating');
        $response->assertSeeHtml('user_name');
        $response->assertSeeHtml('title');
        $response->assertSeeHtml('review');
        $response->assertSeeHtml('active');
        $response->assertSeeHtml($productReview->rating);
        $response->assertSeeHtml($productReview->user_name);
        $response->assertSeeHtml($productReview->title);
        $response->assertSeeHtml($productReview->review);
        $response->assertSeeHtml($productReview->active);
    }

    public function test_a_product_review_cannot_be_edited_by_guest(): void
    {
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $response = $this->get($this->getEditUri($productReview->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_product_review_cannot_be_edited_by_user(): void
    {
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $response = $this->actingAsUser()->get($this->getEditUri($productReview->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_product_review_with_invalid_type_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri('test'));
        $response->assertNotFound();
    }

    public function test_a_product_review_with_invalid_value_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri(10));
        $response->assertNotFound();
    }
}
