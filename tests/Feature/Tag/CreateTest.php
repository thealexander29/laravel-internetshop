<?php

namespace Tag;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Tag\TestCase;

class CreateTest extends TestCase
{
    use RefreshDatabase;
    private const URI = '/admin/tags/create';

    private function getUri(): string
    {
        return self::URI;
    }

    public function test_a_tag_can_be_created_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getUri());
        $response->assertOk();
        $response->assertViewIs('tag.create');
        $response->assertSeeText('Добавить тег');
        $response->assertSeeHtml('title');
    }

    public function test_a_tag_cannot_be_created_by_guest(): void
    {
        $response = $this->get($this->getUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_tag_cannot_be_created_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }
}
