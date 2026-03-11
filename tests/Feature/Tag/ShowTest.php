<?php

namespace Tests\Feature\Tag;

use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_tag_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $tag = Tag::factory()->create();
        $response = $this->actingAsAdmin()->get($this->getShowUri($tag->id));
        $response->assertOk();
        $response->assertViewIs('tag.show');
        $response->assertViewHas('tag', $tag);
        $response->assertSeeHtml($this->getEditUri($tag->id));
        $response->assertSeeText('Редактировать');
        $response->assertSeeHtml($this->getDeleteUri($tag->id));
        $response->assertSeeHtml('Удалить');
        $response->assertSeeText($tag->id);
        $response->assertSeeText($tag->title);
        $response->assertSeeText($tag->created_at);
        $response->assertSeeText($tag->updated_at);
        $response->assertSeeText($tag->products->pluck('title')->toArray());
    }

    public function test_a_tag_show_cannot_be_viewed_by_guest(): void
    {
        $tag = Tag::factory()->create();
        $response = $this->get($this->getShowUri($tag->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_tag_show_cannot_be_viewed_by_user(): void
    {
        $tag = Tag::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($tag->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_tag_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_tag_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }
}
