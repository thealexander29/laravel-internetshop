<?php

namespace Tests\Feature\Menu;

use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_menu_show_can_be_viewed_by_admin(): void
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
        $response = $this->actingAsAdmin()->get($this->getShowUri($menu->id));
        $response->assertOk();
        $response->assertViewIs('menu.show');
        $response->assertViewHas('menu', $menu);
        $response->assertSeeHtml($this->getEditUri($menu->id));
        $response->assertSeeText('Редактировать');
        $response->assertSeeHtml($this->getDeleteUri($menu->id));
        $response->assertSeeHtml('Удалить');
        $response->assertSeeText($menu->id);
        $response->assertSeeText($menu->title);
        $response->assertSeeText($menu->url);
        $response->assertSeeText($menu->type);
        $response->assertSeeText($menu->activeTitle);
        $response->assertSeeText($menu->sort);
        $response->assertSeeText($menu->parent->title);
        $response->assertSeeText($menu->created_at);
        $response->assertSeeText($menu->updated_at);
    }

    public function test_a_menu_show_cannot_be_viewed_by_guest(): void
    {
        $menu = Menu::factory()->create();
        $response = $this->get($this->getShowUri($menu->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_menu_show_cannot_be_viewed_by_user(): void
    {
        $menu = Menu::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($menu->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_menu_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_menu_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }
}
