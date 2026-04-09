<?php

namespace Tests\Unit\Models;

use App\Http\Filters\MailFilter;
use App\Models\Mail;
use App\Models\SubscriptionType;
use App\Services\Mail\MailService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MailTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_mail_is_model(): void
    {
        $mail = Mail::factory()->create();
        $this->assertInstanceOf(Mail::class, $mail);
    }

    public function test_a_mail_can_get_service(): void
    {
        $mail = Mail::factory()->create();
        $mailService = $mail->getService();
        $this->assertInstanceOf(MailService::class, $mailService);
    }

    public function test_a_model_mail_can_get_filter(): void
    {
        $mailFilter = Mail::getFilter([
            'page'     => 1,
            'per_page' => 10,
            'sort'     => 'id',
            'order'    => 'desc',
        ]);
        $this->assertInstanceOf(MailFilter::class, $mailFilter);
    }

    public function test_a_mail_has_subscription_type(): void
    {
        $createdSubscriptionType = SubscriptionType::factory()->create();
        $subscriptionType = SubscriptionType::find($createdSubscriptionType->id);
        $mail = Mail::factory()->create(['subscription_type_id' => $subscriptionType->id]);
        $this->assertEquals($subscriptionType, $mail->subscriptionType);
        $this->assertInstanceOf(SubscriptionType::class, $mail->subscriptionType);
    }

    public function test_a_mail_can_edit(): void
    {
        $mail = Mail::factory()->create(['sent_at' => null]);
        $mail2 = Mail::factory()->create(['sent_at' => date('Y-m-d H:i:s')]);
        $this->assertTrue($mail->canEdit);
        $this->assertFalse($mail2->canEdit);
    }
}
