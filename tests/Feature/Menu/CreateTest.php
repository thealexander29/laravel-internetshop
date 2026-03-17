<?php

namespace Tests\Feature\Menu;

use Illuminate\Foundation\Testing\RefreshDatabase;

class CreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_menu_can_be_created_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getCreateUri());
        $response->assertOk();
        $response->assertViewIs('menu.create');
        $response->assertSeeText('Добавить элемент меню');
        $response->assertSeeHtml($this->getStoreUri());
        $response->assertSeeHtml('Добавить');
        $response->assertSeeHtml('title');
        $response->assertSeeHtml('url');
        $response->assertSeeHtml('type');
        $response->assertSeeHtml('active');
        $response->assertSeeHtml('sort');
        $response->assertSeeHtml('parent_id');
    }

    public function test_a_menu_cannot_be_created_by_guest(): void
    {
        $response = $this->get($this->getCreateUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_menu_cannot_be_created_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getCreateUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }
}
