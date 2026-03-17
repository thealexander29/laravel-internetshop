<?php

namespace Tests\Feature\Page;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EditTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_page_can_be_edited_by_admin(): void
    {
        $this->withoutExceptionHandling();
        Page::query()->create([
            'title' => 'Parent page',
            'code'  => 'parent_page',
        ]);
        $page = Page::factory()->create([
            'parent_id' => 1,
        ]);
        $response = $this->actingAsAdmin()->get($this->getEditUri($page->id));
        $response->assertOk();
        $response->assertViewIs('page.edit');
        $response->assertViewHas('page', $page);
        $response->assertSeeText('Редактировать страницу сайта');
        $response->assertSeeHtml($this->getUpdateUri($page->id));
        $response->assertSeeHtml('Редактировать');
        $response->assertSeeHtml('title');
        $response->assertSeeHtml('code');
        $response->assertSeeHtml('background_image');
        $response->assertSeeHtml('parent_id');
        $response->assertSeeHtml('content');
        $response->assertSeeHtml($page->title);
        $response->assertSeeHtml($page->code);
        $response->assertSeeHtml($page->background_image);
        $response->assertSeeHtml($page->parent->title);
        $response->assertSeeHtml($page->content);
    }

    public function test_a_page_cannot_be_edited_by_guest(): void
    {
        $page = Page::factory()->create();
        $response = $this->get($this->getEditUri($page->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_page_cannot_be_edited_by_user(): void
    {
        $page = Page::factory()->create();
        $response = $this->actingAsUser()->get($this->getEditUri($page->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_page_with_invalid_type_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri('test'));
        $response->assertNotFound();
    }

    public function test_a_page_with_invalid_value_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri(10));
        $response->assertNotFound();
    }
}
