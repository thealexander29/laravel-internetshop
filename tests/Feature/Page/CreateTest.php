<?php

namespace Tests\Feature\Page;

use Illuminate\Foundation\Testing\RefreshDatabase;

class CreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_page_can_be_created_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getCreateUri());
        $response->assertOk();
        $response->assertViewIs('page.create');
        $response->assertSeeText('Добавить страницу сайта');
        $response->assertSeeHtml($this->getStoreUri());
        $response->assertSeeHtml('Добавить');
        $response->assertSeeHtml('title');
        $response->assertSeeHtml('code');
        $response->assertSeeHtml('background_image');
        $response->assertSeeHtml('parent_id');
        $response->assertSeeHtml('content');
    }

    public function test_a_page_cannot_be_created_by_guest(): void
    {
        $response = $this->get($this->getCreateUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_page_cannot_be_created_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getCreateUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }
}
