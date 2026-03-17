<?php

namespace Tests\Feature\Group;

use App\Models\Group;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EditTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_group_can_be_edited_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $group = Group::factory()->create();
        $response = $this->actingAsAdmin()->get($this->getEditUri($group->id));
        $response->assertOk();
        $response->assertViewIs('group.edit');
        $response->assertViewHas('group', $group);
        $response->assertSeeText('Редактировать группу');
        $response->assertSeeHtml($this->getUpdateUri($group->id));
        $response->assertSeeHtml('Редактировать');
        $response->assertSeeHtml('title');
        $response->assertSeeHtml($group->title);
    }

    public function test_a_group_cannot_be_edited_by_guest(): void
    {
        $group = Group::factory()->create();
        $response = $this->get($this->getEditUri($group->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_group_cannot_be_edited_by_user(): void
    {
        $group = Group::factory()->create();
        $response = $this->actingAsUser()->get($this->getEditUri($group->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_group_with_invalid_type_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri('test'));
        $response->assertNotFound();
    }

    public function test_a_group_with_invalid_value_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri(10));
        $response->assertNotFound();
    }
}
