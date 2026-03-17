<?php

namespace Tests\Feature\Payment;

use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_payment_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $payment = Payment::factory()->create();
        $response = $this->actingAsAdmin()->get($this->getShowUri($payment->id));
        $response->assertOk();
        $response->assertViewIs('payment.show');
        $response->assertViewHas('payment', $payment);
        $response->assertSeeHtml($this->getEditUri($payment->id));
        $response->assertSeeText('Редактировать');
        $response->assertSeeHtml($this->getDeleteUri($payment->id));
        $response->assertSeeHtml('Удалить');
        $response->assertSeeText($payment->id);
        $response->assertSeeText($payment->title);
        $response->assertSeeText($payment->code);
        $response->assertSeeText($payment->created_at);
        $response->assertSeeText($payment->updated_at);
    }

    public function test_a_payment_show_cannot_be_viewed_by_guest(): void
    {
        $payment = Payment::factory()->create();
        $response = $this->get($this->getShowUri($payment->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_payment_show_cannot_be_viewed_by_user(): void
    {
        $payment = Payment::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($payment->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_payment_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_payment_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }
}
