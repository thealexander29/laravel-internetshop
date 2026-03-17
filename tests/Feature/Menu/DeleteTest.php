<?php

namespace Tests\Feature\Menu;

use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_menu_can_be_deleted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $menu = Menu::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($menu->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_menu_cannot_be_deleted_by_guest(): void
    {
        $menu = Menu::factory()->create();
        $response = $this->delete($this->getDeleteUri($menu->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_menu_cannot_be_deleted_by_user(): void
    {
        $menu = Menu::factory()->create();
        $response = $this->actingAsUser()->delete($this->getDeleteUri($menu->id));
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_menu_with_relation_to_the_parent_cannot_be_deleted(): void
    {
        $menu = Menu::factory()->create();
        Menu::factory()->create(['parent_id' => $menu->id]);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($menu->id));
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 2);
    }

    public function test_a_menu_with_invalid_type_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri('test'));
        $response->assertNotFound();
    }

    public function test_a_menu_with_invalid_value_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri(10));
        $response->assertNotFound();
    }
}
