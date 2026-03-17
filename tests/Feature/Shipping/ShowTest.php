<?php

namespace Tests\Feature\Shipping;

use App\Models\Shipping;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_shipping_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $shipping = Shipping::factory()->create();
        $response = $this->actingAsAdmin()->get($this->getShowUri($shipping->id));
        $response->assertOk();
        $response->assertViewIs('shipping.show');
        $response->assertViewHas('shipping', $shipping);
        $response->assertSeeHtml($this->getEditUri($shipping->id));
        $response->assertSeeText('Редактировать');
        $response->assertSeeHtml($this->getDeleteUri($shipping->id));
        $response->assertSeeHtml('Удалить');
        $response->assertSeeText($shipping->id);
        $response->assertSeeText($shipping->title);
        $response->assertSeeText($shipping->code);
        $response->assertSeeText($shipping->created_at);
        $response->assertSeeText($shipping->updated_at);
    }

    public function test_a_shipping_show_cannot_be_viewed_by_guest(): void
    {
        $shipping = Shipping::factory()->create();
        $response = $this->get($this->getShowUri($shipping->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_shipping_show_cannot_be_viewed_by_user(): void
    {
        $shipping = Shipping::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($shipping->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_shipping_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_shipping_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }
}
