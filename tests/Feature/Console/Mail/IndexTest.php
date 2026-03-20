<?php

namespace Tests\Feature\Console\Mail;

use App\Mail\Mail\SendMail;
use App\Models\Mail;
use App\Models\Subscription;
use App\Models\SubscriptionType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail as FacadeMail;
use Tests\TestCase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    private function runCommand(): void
    {
        call_user_func(new \App\Http\Controllers\Console\Mail\SendController());
    }

    public function test_a_mail_can_be_sended(): void
    {
        $this->withoutExceptionHandling();
        $subscriptionType = SubscriptionType::factory()->create();
        $subscriptions = Subscription::factory(2)->create([
            'subscription_type_id' => $subscriptionType->id,
        ]);
        $mail = Mail::factory()->create([
            'subscription_type_id' => $subscriptionType->id,
            'send_at'              => date('Y-m-d H:i:s'),
            'sent_at'              => null,
        ]);
        $this->assertEmpty($mail->sent_at);
        FacadeMail::fake();
        $this->runCommand();
        $updatedMail = Mail::query()->find($mail->id);
        $this->assertEquals($mail->id, $updatedMail->id);
        $this->assertNotEmpty($updatedMail->sent_at);
        foreach ($subscriptions as $subscription) {
            FacadeMail::assertSent(function (SendMail $sendMail) use ($mail, $subscription) {
                return $sendMail->hasTo($subscription->email)
                    && $sendMail->hasSubject($mail->title);
            });
        }
    }

    public function test_a_mail_with_not_available_value_of_send_at_cannot_be_sended(): void
    {
        $this->withoutExceptionHandling();
        $subscriptionType = SubscriptionType::factory()->create();
        Subscription::factory(2)->create([
            'subscription_type_id' => $subscriptionType->id,
        ]);
        $mail = Mail::factory()->create([
            'subscription_type_id' => $subscriptionType->id,
            'send_at'              => date('Y-m-d H:i:s', time() + 100_000),
            'sent_at'              => null,
        ]);
        $this->assertEmpty($mail->sent_at);
        FacadeMail::fake();
        $this->runCommand();
        $updatedMail = Mail::query()->find($mail->id);
        $this->assertEquals($mail->id, $updatedMail->id);
        $this->assertEmpty($updatedMail->sent_at);
        FacadeMail::assertNothingSent();
    }

    public function test_a_mail_with_not_available_value_of_sent_at_cannot_be_sended(): void
    {
        $subscriptionType = SubscriptionType::factory()->create();
        Subscription::factory(2)->create([
            'subscription_type_id' => $subscriptionType->id,
        ]);
        $mail = Mail::factory()->create([
            'subscription_type_id' => $subscriptionType->id,
            'send_at'              => date('Y-m-d H:i:s'),
            'sent_at'              => date('Y-m-d H:i:s'),
        ]);
        FacadeMail::fake();
        $this->runCommand();
        $updatedMail = Mail::query()->find($mail->id);
        $this->assertEquals($mail->id, $updatedMail->id);
        $this->assertEquals($mail->sent_at, $updatedMail->sent_at);
        FacadeMail::assertNothingSent();
    }
}
