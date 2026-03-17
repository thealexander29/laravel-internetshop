<?php

namespace Tests\Feature\Group;

use App\Models\Group;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_group_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $group = Group::factory()->create();
        $response = $this->actingAsAdmin()->get($this->getShowUri($group->id));
        $response->assertOk();
        $response->assertViewIs('group.show');
        $response->assertViewHas('group', $group);
        $response->assertSeeHtml($this->getEditUri($group->id));
        $response->assertSeeText('Редактировать');
        $response->assertSeeHtml($this->getDeleteUri($group->id));
        $response->assertSeeHtml('Удалить');
        $response->assertSeeText($group->id);
        $response->assertSeeText($group->title);
        $response->assertSeeText($group->created_at);
        $response->assertSeeText($group->updated_at);
    }

    public function test_a_group_show_cannot_be_viewed_by_guest(): void
    {
        $group = Group::factory()->create();
        $response = $this->get($this->getShowUri($group->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_group_show_cannot_be_viewed_by_user(): void
    {
        $group = Group::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($group->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_group_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_group_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }
}
