<?php

namespace Tests\Feature\Menu;

use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EditTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_menu_can_be_edited_by_admin(): void
    {
        $this->withoutExceptionHandling();
        Menu::query()->create([
            'title' => 'Parent menu',
            'url'   => '/parent_url',
            'type'  => 'parent_type',
        ]);
        $menu = Menu::factory()->create([
            'parent_id' => 1,
        ]);
        $response = $this->actingAsAdmin()->get($this->getEditUri($menu->id));
        $response->assertOk();
        $response->assertViewIs('menu.edit');
        $response->assertViewHas('menu', $menu);
        $response->assertSeeText('Редактировать элемент меню');
        $response->assertSeeHtml($this->getUpdateUri($menu->id));
        $response->assertSeeHtml('Редактировать');
        $response->assertSeeHtml('title');
        $response->assertSeeHtml('url');
        $response->assertSeeHtml('type');
        $response->assertSeeHtml('active');
        $response->assertSeeHtml('sort');
        $response->assertSeeHtml('parent_id');
        $response->assertSeeHtml($menu->title);
        $response->assertSeeHtml($menu->url);
        $response->assertSeeHtml($menu->type);
        $response->assertSeeHtml($menu->active);
        $response->assertSeeHtml($menu->sort);
        $response->assertSeeHtml($menu->parent->title);
    }

    public function test_a_menu_cannot_be_edited_by_guest(): void
    {
        $menu = Menu::factory()->create();
        $response = $this->get($this->getEditUri($menu->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_menu_cannot_be_edited_by_user(): void
    {
        $menu = Menu::factory()->create();
        $response = $this->actingAsUser()->get($this->getEditUri($menu->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_menu_with_invalid_type_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri('test'));
        $response->assertNotFound();
    }

    public function test_a_menu_with_invalid_value_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri(10));
        $response->assertNotFound();
    }
}
