<?php

namespace Tests\Feature\Product;

use Illuminate\Foundation\Testing\RefreshDatabase;

class CreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_can_be_created_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getCreateUri());
        $response->assertOk();
        $response->assertViewIs('product.create');
        $response->assertSeeText('Добавить продукт');
        $response->assertSeeHtml($this->getStoreUri());
        $response->assertSeeHtml('Добавить');
        $response->assertSeeHtml('title');
        $response->assertSeeHtml('description');
        $response->assertSeeHtml('content');
        $response->assertSeeHtml('sku');
        $response->assertSeeHtml('price');
        $response->assertSeeHtml('old_price');
        $response->assertSeeHtml('count');
        $response->assertSeeHtml('new');
        $response->assertSeeHtml('hit');
        $response->assertSeeHtml('active');
        $response->assertSeeHtml('sort');
        $response->assertSeeHtml('preview_image');
        $response->assertSeeHtml('product_images');
        $response->assertSeeHtml('category_id');
        $response->assertSeeHtml('tag_ids');
        $response->assertSeeHtml('color_ids');
        $response->assertSeeHtml('group_id');
    }

    public function test_a_product_cannot_be_created_by_guest(): void
    {
        $response = $this->get($this->getCreateUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_product_cannot_be_created_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getCreateUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }
}
