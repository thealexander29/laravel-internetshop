<?php

namespace Tests\Feature\Banner;

use Illuminate\Foundation\Testing\RefreshDatabase;

class CreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_banner_can_be_created_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getCreateUri());
        $response->assertOk();
        $response->assertViewIs('banner.create');
        $response->assertSeeText('Добавить баннер');
        $response->assertSeeHtml($this->getStoreUri());
        $response->assertSeeHtml('Добавить');
        $response->assertSeeHtml('title');
        $response->assertSeeHtml('image');
        $response->assertSeeHtml('content');
        $response->assertSeeHtml('button_text');
        $response->assertSeeHtml('button_url');
        $response->assertSeeHtml('product_id');
        $response->assertSeeHtml('category_id');
        $response->assertSeeHtml('type');
        $response->assertSeeHtml('active');
        $response->assertSeeHtml('sort');
    }

    public function test_a_banner_cannot_be_created_by_guest(): void
    {
        $response = $this->get($this->getCreateUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_banner_cannot_be_created_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getCreateUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }
}
