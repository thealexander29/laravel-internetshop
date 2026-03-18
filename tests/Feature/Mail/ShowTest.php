<?php

namespace Tests\Feature\Mail;

use App\Models\Mail;
use App\Models\SubscriptionType;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_mail_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $subscriptionType = SubscriptionType::factory()->create();
        $mail = Mail::factory()->create([
            'subscription_type_id' => $subscriptionType->id,
            'sent_at'              => null,
        ]);
        $response = $this->actingAsAdmin()->get($this->getShowUri($mail->id));
        $response->assertOk();
        $response->assertViewIs('mail.show');
        $response->assertViewHas('mail', $mail);
        $response->assertSeeHtml($this->getEditUri($mail->id));
        $response->assertSeeText('Редактировать');
        $response->assertSeeHtml($this->getDeleteUri($mail->id));
        $response->assertSeeHtml('Удалить');
        $response->assertSeeText($mail->id);
        $response->assertSeeText($mail->title);
        $response->assertSeeText($mail->content);
        $response->assertSeeText($mail->subscriptionType->title);
        $response->assertSeeText($mail->send_at);
        $response->assertSeeText($mail->sent_at);
        $response->assertSeeText($mail->created_at);
        $response->assertSeeText($mail->updated_at);
    }

    public function test_a_mail_show_cannot_be_viewed_by_guest(): void
    {
        SubscriptionType::factory()->create();
        $mail = Mail::factory()->create();
        $response = $this->get($this->getShowUri($mail->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_mail_show_cannot_be_viewed_by_user(): void
    {
        SubscriptionType::factory()->create();
        $mail = Mail::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($mail->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_mail_show_with_sent_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $subscriptionType = SubscriptionType::factory()->create();
        $mail = Mail::factory()->create([
            'subscription_type_id' => $subscriptionType->id,
            'sent_at'              => date('Y-m-d H:i:s'),
        ]);
        $response = $this->actingAsAdmin()->get($this->getShowUri($mail->id));
        $response->assertOk();
        $response->assertViewIs('mail.show');
        $response->assertViewHas('mail', $mail);
        $response->assertDontSeeHtml($this->getEditUri($mail->id));
        $response->assertDontSeeText('Редактировать');
        $response->assertSeeHtml($this->getDeleteUri($mail->id));
        $response->assertSeeHtml('Удалить');
        $response->assertSeeText($mail->id);
        $response->assertSeeText($mail->title);
        $response->assertSeeText($mail->content);
        $response->assertSeeText($mail->subscriptionType->title);
        $response->assertSeeText($mail->send_at);
        $response->assertSeeText($mail->sent_at);
        $response->assertSeeText($mail->created_at);
        $response->assertSeeText($mail->updated_at);
    }

    public function test_a_mail_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_mail_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }
}
