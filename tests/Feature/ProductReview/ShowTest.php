<?php

namespace Tests\Feature\ProductReview;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_review_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $response = $this->actingAsAdmin()->get($this->getShowUri($productReview->id));
        $response->assertOk();
        $response->assertViewIs('product_review.show');
        $response->assertViewHas('productReview', $productReview);
        $response->assertSeeHtml($this->getEditUri($productReview->id));
        $response->assertSeeText('Редактировать');
        $response->assertSeeHtml($this->getDeleteUri($productReview->id));
        $response->assertSeeHtml('Удалить');
        $response->assertSeeText($productReview->id);
        $response->assertSeeText($productReview->title);
        $response->assertSeeText($productReview->product->title);
        $response->assertSeeText($productReview->user->name);
        $response->assertSeeText($productReview->user_name);
        $response->assertSeeText($productReview->rating);
        $response->assertSeeText($productReview->activeTitle);
        $response->assertSeeText($productReview->review);
        $response->assertSeeText($productReview->created_at);
        $response->assertSeeText($productReview->updated_at);
    }

    public function test_a_product_review_show_can_be_viewed_by_manager(): void
    {
        $this->withoutExceptionHandling();
        Product::factory()->create();
        User::factory(['name' => 'Test user'])->create();
        $productReview = ProductReview::factory()->create();
        $response = $this->actingAsManager()->get($this->getShowUri($productReview->id));
        $response->assertOk();
        $response->assertViewIs('product_review.show');
        $response->assertViewHas('productReview', $productReview);
        $response->assertSeeHtml($this->getEditUri($productReview->id));
        $response->assertSeeText('Редактировать');
        $response->assertSeeHtml($this->getDeleteUri($productReview->id));
        $response->assertSeeHtml('Удалить');
        $response->assertSeeText($productReview->id);
        $response->assertSeeText($productReview->title);
        $response->assertSeeText($productReview->product->title);
        $response->assertDontSeeText($productReview->user->name);
        $response->assertSeeText($productReview->user_name);
        $response->assertSeeText($productReview->rating);
        $response->assertSeeText($productReview->activeTitle);
        $response->assertSeeText($productReview->review);
        $response->assertSeeText($productReview->created_at);
        $response->assertSeeText($productReview->updated_at);
    }

    public function test_a_product_review_show_cannot_be_viewed_by_guest(): void
    {
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $response = $this->get($this->getShowUri($productReview->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_product_review_show_cannot_be_viewed_by_user(): void
    {
        Product::factory()->create();
        User::factory()->create();
        $productReview = ProductReview::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($productReview->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_product_review_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_product_review_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }
}
