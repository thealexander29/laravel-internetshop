<?php

namespace Tests\Feature\Shipping;

use App\Models\Shipping;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EditTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_shipping_can_be_edited_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $shipping = Shipping::factory()->create();
        $response = $this->actingAsAdmin()->get($this->getEditUri($shipping->id));
        $response->assertOk();
        $response->assertViewIs('shipping.edit');
        $response->assertViewHas('shipping', $shipping);
        $response->assertSeeText('Редактировать доставку');
        $response->assertSeeHtml($this->getUpdateUri($shipping->id));
        $response->assertSeeHtml('Редактировать');
        $response->assertSeeHtml('title');
        $response->assertSeeHtml('code');
        $response->assertSeeHtml($shipping->title);
        $response->assertSeeHtml($shipping->code);
    }

    public function test_a_shipping_cannot_be_edited_by_guest(): void
    {
        $shipping = Shipping::factory()->create();
        $response = $this->get($this->getEditUri($shipping->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_shipping_cannot_be_edited_by_user(): void
    {
        $shipping = Shipping::factory()->create();
        $response = $this->actingAsUser()->get($this->getEditUri($shipping->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_shipping_with_invalid_type_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri('test'));
        $response->assertNotFound();
    }

    public function test_a_shipping_with_invalid_value_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri(10));
        $response->assertNotFound();
    }
}
