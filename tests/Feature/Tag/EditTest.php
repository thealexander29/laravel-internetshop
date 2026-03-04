<?php

namespace Tag;

use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Tag\TestCase;

class EditTest extends TestCase
{
    use RefreshDatabase;
    private const URI_TEMPLATE = '/admin/tags/{id}/edit';

    private function getUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::URI_TEMPLATE);
    }

    public function test_a_tag_can_be_edited_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $tag = Tag::factory()->create();
        $response = $this->actingAsAdmin()->get($this->getUri($tag->id));
        $response->assertOk();
        $response->assertViewIs('tag.edit');
        $response->assertSeeText('Редактировать тег');
        $response->assertSeeHtml('title');
        $response->assertSeeHtml($tag->title);
    }

    public function test_a_tag_cannot_be_edited_by_guest(): void
    {
        $tag = Tag::factory()->create();
        $response = $this->get($this->getUri($tag->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_tag_cannot_be_edited_by_user(): void
    {
        $tag = Tag::factory()->create();
        $response = $this->actingAsUser()->get($this->getUri($tag->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_tag_with_invalid_type_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getUri('test'));
        $response->assertNotFound();
    }

    public function test_a_tag_with_invalid_value_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getUri(10));
        $response->assertNotFound();
    }
}
