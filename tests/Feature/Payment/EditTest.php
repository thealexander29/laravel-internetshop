<?php

namespace Tests\Feature\Payment;

use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EditTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_payment_can_be_edited_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $payment = Payment::factory()->create();
        $response = $this->actingAsAdmin()->get($this->getEditUri($payment->id));
        $response->assertOk();
        $response->assertViewIs('payment.edit');
        $response->assertViewHas('payment', $payment);
        $response->assertSeeText('Редактировать оплату');
        $response->assertSeeHtml($this->getUpdateUri($payment->id));
        $response->assertSeeHtml('Редактировать');
        $response->assertSeeHtml('title');
        $response->assertSeeHtml('code');
        $response->assertSeeHtml($payment->title);
        $response->assertSeeHtml($payment->code);
    }

    public function test_a_payment_cannot_be_edited_by_guest(): void
    {
        $payment = Payment::factory()->create();
        $response = $this->get($this->getEditUri($payment->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_payment_cannot_be_edited_by_user(): void
    {
        $payment = Payment::factory()->create();
        $response = $this->actingAsUser()->get($this->getEditUri($payment->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_payment_with_invalid_type_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri('test'));
        $response->assertNotFound();
    }

    public function test_a_payment_with_invalid_value_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri(10));
        $response->assertNotFound();
    }
}
