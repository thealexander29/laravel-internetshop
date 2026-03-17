<?php

namespace Tests\Feature\Group;

use App\Models\Group;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_group_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $group = Group::factory()->create();
        $data = [
            'title' => 'Test group',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($group->id), $data);
        $response->assertRedirect($this->getShowUri($group->id));
        $updatedGroup = Group::query()->find($group->id);
        $this->assertEquals($group->id, $updatedGroup->id);
        $this->assertEquals($data['title'], $updatedGroup->title);
    }

    public function test_a_group_cannot_be_updated_by_guest(): void
    {
        $group = Group::factory()->create();
        $data = [
            'title' => 'Test group',
        ];
        $response = $this->patch($this->getUpdateUri($group->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_group_cannot_be_updated_by_user(): void
    {
        $group = Group::factory()->create();
        $data = [
            'title' => 'Test group',
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($group->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_group_with_empty_data_cannot_be_updated(): void
    {
        $group = Group::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($group->id));
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_group_with_empty_title_cannot_be_updated(): void
    {
        $group = Group::factory()->create();
        $data = [
            'title' => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($group->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_group_with_with_invalid_type_of_title_cannot_be_updated(): void
    {
        $group = Group::factory()->create();
        $data = [
            'title' => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($group->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_group_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test group',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_group_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test group',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }
}
