<?php

namespace Tests\Feature\Page;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_page_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        Page::query()->create([
            'title' => 'Parent page',
            'code'  => 'parent_page',
        ]);
        $page = Page::factory()->create([
            'parent_id' => 1,
        ]);
        $response = $this->actingAsAdmin()->get($this->getShowUri($page->id));
        $response->assertOk();
        $response->assertViewIs('page.show');
        $response->assertViewHas('page', $page);
        $response->assertSeeHtml($this->getEditUri($page->id));
        $response->assertSeeText('Редактировать');
        $response->assertSeeHtml($this->getDeleteUri($page->id));
        $response->assertSeeHtml('Удалить');
        $response->assertSeeText($page->id);
        $response->assertSeeText($page->title);
        $response->assertSeeText($page->code);
        $response->assertSeeHtml($page->background_image);
        $response->assertSeeText($page->parent->title);
        $response->assertSeeText($page->content);
        $response->assertSeeText($page->created_at);
        $response->assertSeeText($page->updated_at);
    }

    public function test_a_page_show_cannot_be_viewed_by_guest(): void
    {
        $page = Page::factory()->create();
        $response = $this->get($this->getShowUri($page->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_page_show_cannot_be_viewed_by_user(): void
    {
        $page = Page::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($page->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_page_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_page_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }
}
