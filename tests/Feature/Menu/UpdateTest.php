<?php

namespace Tests\Feature\Menu;

use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_menu_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $menu = Menu::factory()->create();
        $data = [
            'title' => 'Test menu',
            'url'   => '/test_url',
            'type'  => 'test_type',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($menu->id), $data);
        $response->assertRedirect($this->getShowUri($menu->id));
        $updatedMenu = Menu::query()->find($menu->id);
        $this->assertEquals($menu->id, $updatedMenu->id);
        $this->assertEquals($data['title'], $updatedMenu->title);
        $this->assertEquals($data['url'], $updatedMenu->url);
        $this->assertEquals($data['type'], $updatedMenu->type);
    }

    public function test_a_menu_cannot_be_updated_by_guest(): void
    {
        $menu = Menu::factory()->create();
        $data = [
            'title' => 'Test menu',
            'url'   => '/test_url',
            'type'  => 'test_type',
        ];
        $response = $this->patch($this->getUpdateUri($menu->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_menu_cannot_be_updated_by_user(): void
    {
        $menu = Menu::factory()->create();
        $data = [
            'title' => 'Test menu',
            'url'   => '/test_url',
            'type'  => 'test_type',
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($menu->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_menu_with_full_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        Menu::factory(2)->create();
        $menu = Menu::factory()->create();
        $data = [
            'title'    => 'Test menu',
            'url'      => '/test_url',
            'type'     => 'test_type',
            'active'   => true,
            'sort'     => 10,
            'parent_id' => 2,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($menu->id), $data);
        $response->assertRedirect($this->getShowUri($menu->id));
        $updatedMenu = Menu::query()->find($menu->id);
        $this->assertEquals($menu->id, $updatedMenu->id);
        $this->assertEquals($data['title'], $updatedMenu->title);
        $this->assertEquals($data['url'], $updatedMenu->url);
        $this->assertEquals($data['type'], $updatedMenu->type);
        $this->assertEquals($data['active'], $updatedMenu->active);
        $this->assertEquals($data['sort'], $updatedMenu->sort);
        $this->assertEquals($data['parent_id'], $updatedMenu->parent_id);
    }

    public function test_a_menu_with_clear_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        Menu::factory()->create();
        $menu = Menu::factory()->create([
            'title'    => 'Test menu',
            'url'      => '/test_url',
            'type'     => 'test_type',
            'active'   => true,
            'sort'     => 10,
            'parent_id' => 1,
        ]);
        $this->assertNotEmpty($menu->active);
        $this->assertNotEmpty($menu->sort);
        $this->assertNotEmpty($menu->parent_id);
        $data = [
            'title'     => $menu->title,
            'url'       => $menu->url,
            'type'      => $menu->type,
            'active'    => null,
            'sort'      => null,
            'parent_id' => null,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($menu->id), $data);
        $response->assertRedirect($this->getShowUri($menu->id));
        $updatedMenu = Menu::query()->find($menu->id);
        $this->assertEquals($menu->id, $updatedMenu->id);
        $this->assertEmpty($updatedMenu->active);
        $this->assertEmpty($updatedMenu->sort);
        $this->assertEmpty($updatedMenu->parent_id);
    }

    public function test_a_menu_with_empty_data_cannot_be_updated(): void
    {
        $menu = Menu::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($menu->id));
        $response->assertRedirectBackWithErrors(['title', 'url', 'type']);
        $response->assertInvalid('title');
        $response->assertInvalid('url');
        $response->assertInvalid('type');
    }

    public function test_a_menu_with_empty_title_cannot_be_updated(): void
    {
        $menu = Menu::factory()->create();
        $data = [
            'title' => '',
            'url'   => $menu->url,
            'type'  => $menu->type,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($menu->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_menu_with_invalid_type_of_title_cannot_be_updated(): void
    {
        $menu = Menu::factory()->create();
        $data = [
            'title' => 123,
            'url'   => $menu->url,
            'type'  => $menu->type,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($menu->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_menu_with_empty_url_cannot_be_updated(): void
    {
        $menu = Menu::factory()->create();
        $data = [
            'title' => $menu->title,
            'url'   => '',
            'type'  => $menu->type,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($menu->id), $data);
        $response->assertRedirectBackWithErrors('url');
        $response->assertInvalid('url');
    }

    public function test_a_menu_with_invalid_type_of_url_cannot_be_updated(): void
    {
        $menu = Menu::factory()->create();
        $data = [
            'title' => $menu->title,
            'url'   => 123,
            'type'  => $menu->type,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($menu->id), $data);
        $response->assertRedirectBackWithErrors('url');
        $response->assertInvalid('url');
    }

    public function test_a_menu_with_empty_type_cannot_be_updated(): void
    {
        $menu = Menu::factory()->create();
        $data = [
            'title' => $menu->title,
            'url'   => $menu->url,
            'type'  => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($menu->id), $data);
        $response->assertRedirectBackWithErrors('type');
        $response->assertInvalid('type');
    }

    public function test_a_menu_with_invalid_type_of_type_cannot_be_updated(): void
    {
        $menu = Menu::factory()->create();
        $data = [
            'title' => $menu->title,
            'url'   => $menu->url,
            'type'  => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($menu->id), $data);
        $response->assertRedirectBackWithErrors('type');
        $response->assertInvalid('type');
    }

    public function test_a_menu_with_invalid_type_of_active_cannot_be_updated(): void
    {
        $menu = Menu::factory()->create();
        $data = [
            'title'  => $menu->title,
            'url'    => $menu->url,
            'type'   => $menu->type,
            'active' => 'test_active',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($menu->id), $data);
        $response->assertRedirectBackWithErrors('active');
        $response->assertInvalid('active');
    }

    public function test_a_menu_with_invalid_type_of_sort_cannot_be_updated(): void
    {
        $menu = Menu::factory()->create();
        $data = [
            'title' => $menu->title,
            'url'   => $menu->url,
            'type'  => $menu->type,
            'sort'  => 'test_sort',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($menu->id), $data);
        $response->assertRedirectBackWithErrors('sort');
        $response->assertInvalid('sort');
    }

    public function test_a_menu_with_invalid_type_of_parent_id_cannot_be_updated(): void
    {
        $menu = Menu::factory()->create();
        $data = [
            'title'     => $menu->title,
            'url'       => $menu->url,
            'type'      => $menu->type,
            'parent_id' => 'test_parent_id',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($menu->id), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
    }

    public function test_a_menu_with_invalid_value_of_parent_id_cannot_be_updated(): void
    {
        $menu = Menu::factory()->create();
        $data = [
            'title'     => $menu->title,
            'url'       => $menu->url,
            'type'      => $menu->type,
            'parent_id' => 10,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($menu->id), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
    }

    public function test_a_menu_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test menu',
            'url'   => '/test_url',
            'type'  => 'test_type',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_menu_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test menu',
            'url'   => '/test_url',
            'type'  => 'test_type',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }
}
