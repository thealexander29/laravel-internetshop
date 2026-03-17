<?php

namespace Tests\Feature\Color;

use App\Models\Color;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EditTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_color_can_be_edited_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $color = Color::factory()->create();
        $response = $this->actingAsAdmin()->get($this->getEditUri($color->id));
        $response->assertOk();
        $response->assertViewIs('color.edit');
        $response->assertViewHas('color', $color);
        $response->assertSeeText('Редактировать цвет');
        $response->assertSeeHtml($this->getUpdateUri($color->id));
        $response->assertSeeHtml('Редактировать');
        $response->assertSeeHtml('title');
        $response->assertSeeHtml('rgb_value');
        $response->assertSeeHtml($color->title);
        $response->assertSeeHtml($color->rgb_value);
    }

    public function test_a_color_cannot_be_edited_by_guest(): void
    {
        $color = Color::factory()->create();
        $response = $this->get($this->getEditUri($color->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_color_cannot_be_edited_by_user(): void
    {
        $color = Color::factory()->create();
        $response = $this->actingAsUser()->get($this->getEditUri($color->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_color_with_invalid_type_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri('test'));
        $response->assertNotFound();
    }

    public function test_a_color_with_invalid_value_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri(10));
        $response->assertNotFound();
    }
}
