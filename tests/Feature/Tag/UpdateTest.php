<?php

namespace Tests\Feature\Tag;

use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_tag_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $tag = Tag::factory()->create();
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($tag->id), $data);
        $response->assertRedirect($this->getShowUri($tag->id));
        $updatedTag = Tag::query()->find($tag->id);
        $this->assertEquals($tag->id, $updatedTag->id);
        $this->assertEquals($data['title'], $updatedTag->title);
    }

    public function test_a_tag_cannot_be_updated_by_guest(): void
    {
        $tag = Tag::factory()->create();
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->patch($this->getUpdateUri($tag->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_tag_cannot_be_updated_by_user(): void
    {
        $tag = Tag::factory()->create();
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($tag->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_tag_with_empty_data_cannot_be_updated(): void
    {
        $tag = Tag::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($tag->id));
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_tag_with_empty_title_cannot_be_updated(): void
    {
        $tag = Tag::factory()->create();
        $data = [
            'title' => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($tag->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_tag_with_with_invalid_type_of_title_cannot_be_updated(): void
    {
        $tag = Tag::factory()->create();
        $data = [
            'title' => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($tag->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_tag_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_tag_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }
}
