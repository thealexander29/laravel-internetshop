<?php

namespace Tests\Feature\Mail;

use App\Models\Mail;
use App\Models\SubscriptionType;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EditTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_mail_can_be_edited_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $subscriptionType = SubscriptionType::factory()->create();
        $mail = Mail::factory()->create([
            'subscription_type_id' => $subscriptionType->id,
            'sent_at'              => null,
        ]);
        $response = $this->actingAsAdmin()->get($this->getEditUri($mail->id));
        $response->assertOk();
        $response->assertViewIs('mail.edit');
        $response->assertViewHas('mail', $mail);
        $response->assertSeeText('Редактировать рассылку');
        $response->assertSeeHtml($this->getUpdateUri($mail->id));
        $response->assertSeeHtml('Редактировать');
        $response->assertSeeHtml('title');
        $response->assertSeeHtml('content');
        $response->assertSeeHtml('subscription_type_id');
        $response->assertSeeHtml('send_at');
        $response->assertSeeHtml($mail->title);
        $response->assertSeeHtml($mail->content);
        $response->assertSeeHtml($mail->subscriptionType->title);
        $response->assertSeeHtml($mail->send_at);
    }

    public function test_a_mail_cannot_be_edited_by_guest(): void
    {
        $mail = Mail::factory()->create();
        $response = $this->get($this->getEditUri($mail->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_mail_cannot_be_edited_by_user(): void
    {
        $mail = Mail::factory()->create();
        $response = $this->actingAsUser()->get($this->getEditUri($mail->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_mail_with_sent_at_cannot_be_edited(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        $mail = Mail::factory()->create([
            'subscription_type_id' => $subscriptionType->id,
            'sent_at'              => date('Y-m-d H:i:s'),
        ]);
        $response = $this->actingAsAdmin()->get($this->getEditUri($mail->id));
        $response->assertRedirect($this->getShowUri($mail->id));
    }

    public function test_a_mail_with_invalid_type_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri('test'));
        $response->assertNotFound();
    }

    public function test_a_mail_with_invalid_value_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri(10));
        $response->assertNotFound();
    }
}
