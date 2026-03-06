<?php

namespace Tag;

use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Tag\TestCase;

class UpdateTest extends TestCase
{
    use RefreshDatabase;
    private const URI_TEMPLATE = '/admin/tags/{id}';

    private function getUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::URI_TEMPLATE);
    }

    public function test_a_tag_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $tag = Tag::factory()->create();
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUri($tag->id), $data);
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
        $response = $this->patch($this->getUri($tag->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_tag_cannot_be_updated_by_user(): void
    {
        $tag = Tag::factory()->create();
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->actingAsUser()->patch($this->getUri($tag->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_tag_with_empty_data_cannot_be_updated(): void
    {
        $tag = Tag::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUri($tag->id));
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_tag_with_empty_title_cannot_be_updated(): void
    {
        $tag = Tag::factory()->create();
        $data = [
            'title' => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUri($tag->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_tag_with_with_invalid_type_of_title_cannot_be_updated(): void
    {
        $tag = Tag::factory()->create();
        $data = [
            'title' => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUri($tag->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_tag_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_tag_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUri(10), $data);
        $response->assertNotFound();
    }
}
