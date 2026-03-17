<?php

namespace Tests\Feature\Color;

use App\Models\Color;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_color_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $color = Color::factory()->create();
        $response = $this->actingAsAdmin()->get($this->getShowUri($color->id));
        $response->assertOk();
        $response->assertViewIs('color.show');
        $response->assertViewHas('color', $color);
        $response->assertSeeHtml($this->getEditUri($color->id));
        $response->assertSeeText('Редактировать');
        $response->assertSeeHtml($this->getDeleteUri($color->id));
        $response->assertSeeHtml('Удалить');
        $response->assertSeeText($color->id);
        $response->assertSeeText($color->title);
        $response->assertSeeText($color->rgb_value);
        $response->assertSeeText($color->created_at);
        $response->assertSeeText($color->updated_at);
        $response->assertSeeText($color->products->pluck('title')->toArray());
    }

    public function test_a_color_show_cannot_be_viewed_by_guest(): void
    {
        $color = Color::factory()->create();
        $response = $this->get($this->getShowUri($color->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_color_show_cannot_be_viewed_by_user(): void
    {
        $color = Color::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($color->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_color_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_color_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }
}
