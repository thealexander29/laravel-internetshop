<?php

namespace Tests\Feature\ProductReview;

use Illuminate\Foundation\Testing\RefreshDatabase;

class CreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_review_can_be_created_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getCreateUri());
        $response->assertOk();
        $response->assertViewIs('product_review.create');
        $response->assertSeeText('Добавить отзыв на продукт');
        $response->assertSeeHtml($this->getStoreUri());
        $response->assertSeeHtml('Добавить');
        $response->assertSeeHtml('product_id');
        $response->assertSeeHtml('rating');
        $response->assertSeeHtml('user_name');
        $response->assertSeeHtml('title');
        $response->assertSeeHtml('review');
        $response->assertSeeHtml('active');
    }

    public function test_a_product_review_cannot_be_created_by_guest(): void
    {
        $response = $this->get($this->getCreateUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_product_review_cannot_be_created_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getCreateUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }
}
