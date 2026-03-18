<?php

namespace Tests\Feature\Mail;

use App\Models\Mail;
use App\Models\SubscriptionType;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_mail_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        SubscriptionType::factory(5)->create();
        $mails = Mail::factory(10)->create();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('mail.index');
        $response->assertSeeText('Рассылки');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText($mails->pluck('id')->toArray());
        $response->assertSeeText($mails->pluck('title')->toArray());
        $response->assertSeeText($mails->pluck('subscription_type_id')->toArray());
        $response->assertSeeText($mails->pluck('send_at')->toArray());
        $response->assertSeeText($mails->pluck('sent_at')->toArray());
        $response->assertSeeText($mails->pluck('created_at')->toArray());
        $response->assertSeeText($mails->pluck('updated_at')->toArray());
    }

    public function test_a_mail_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_mail_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_mail_index_with_empty_mails_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('mail.index');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeText('Результаты не найдены');
    }

    public function test_a_mail_index_with_full_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        SubscriptionType::factory(5)->create();
        Mail::factory(20)->create();
        $page = 1;
        $perPage = 1;
        $sort = 'title';
        $order = 'asc';
        $mail = Mail::query()->find(5);
        $sendDate = date('Y-m-d', strtotime($mail->send_at));
        $sentDate = date('Y-m-d', strtotime($mail->sent_at));
        $createdDate = date('Y-m-d', $mail->created_at->timestamp);
        $updatedDate = date('Y-m-d', $mail->updated_at->timestamp);
        $data = [
            'page'               => $page,
            'per_page'           => $perPage,
            'sort'               => $sort,
            'order'              => $order,
            'id'                 => $mail->id,
            'title'              => $mail->title,
            'subscription_types' => [$mail->subscription_type_id],
            'send_at'            => [$sendDate, $sendDate],
            'sent_at'            => [$sentDate, $sentDate],
            'created_at'         => [$createdDate, $createdDate],
            'updated_at'         => [$updatedDate, $updatedDate],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('mail.index');
        $response->assertSeeText('Рассылки');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $filter = Mail::getFilter($data);
        $mails = Mail::query()->orderBy($sort, $order)->filter($filter)->paginate($perPage, page: $page);
        $this->assertEquals($mails->pluck('id')->toArray(), [$mail->id]);
        $response->assertSeeText($mails->pluck('id')->toArray());
        $response->assertSeeText($mails->pluck('title')->toArray());
        $response->assertSeeText($mails->pluck('subscription_type_id')->toArray());
        $response->assertSeeText($mails->pluck('send_at')->toArray());
        $response->assertSeeText($mails->pluck('sent_at')->toArray());
        $response->assertSeeText($mails->pluck('created_at')->toArray());
        $response->assertSeeText($mails->pluck('updated_at')->toArray());
    }

    public function test_a_mail_index_with_page_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        SubscriptionType::factory(5)->create();
        Mail::factory(20)->create();
        $page = 2;
        $perPage = 5;
        $sort = 'id';
        $order = 'desc';
        $data = [
            'page'     => $page,
            'per_page' => $perPage,
            'sort'     => $sort,
            'order'    => $order,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('mail.index');
        $response->assertSeeText('Рассылки');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $mails = Mail::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeText($mails->pluck('id')->toArray());
        $response->assertSeeText($mails->pluck('title')->toArray());
    }

    public function test_a_mail_index_with_invalid_types_of_page_data_cannot_be_viewed(): void
    {
        SubscriptionType::factory(5)->create();
        Mail::factory(20)->create();
        $data = [
            'page'     => 'test',
            'per_page' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_mail_index_with_invalid_values_of_page_data_cannot_be_viewed(): void
    {
        SubscriptionType::factory(5)->create();
        Mail::factory(20)->create();
        $data = [
            'page'     => -1,
            'per_page' => -1,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_mail_index_with_sort_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        SubscriptionType::factory(5)->create();
        Mail::factory(20)->create();
        $page = 1;
        $perPage = 10;
        $sort = 'title';
        $order = 'asc';
        $data = [
            'page'     => $page,
            'per_page' => $perPage,
            'sort'     => $sort,
            'order'    => $order,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('mail.index');
        $response->assertSeeText('Рассылки');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $mails = Mail::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeTextInOrder($mails->pluck('id')->toArray());
        $response->assertSeeTextInOrder($mails->pluck('title')->toArray());
    }

    public function test_a_mail_index_with_invalid_types_of_sort_data_cannot_be_viewed(): void
    {
        SubscriptionType::factory(5)->create();
        Mail::factory(20)->create();
        $data = [
            'sort'  => 123,
            'order' => 123,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_mail_index_with_invalid_values_of_sort_data_cannot_be_viewed(): void
    {
        SubscriptionType::factory(5)->create();
        Mail::factory(20)->create();
        $data = [
            'sort'  => 'test',
            'order' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_mail_index_with_id_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        SubscriptionType::factory(2)->create();
        $mail = Mail::factory()->create();
        $anotherMail = Mail::factory()->create();
        $this->assertNotEquals($mail->id, $anotherMail->id);
        $data = [
            'id' => $mail->id,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('mail.index');
        $response->assertSeeText('Рассылки');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$mail->id}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMail->id}\"");
    }

    public function test_a_mail_index_with_invalid_types_of_id_cannot_be_viewed(): void
    {
        $data = [
            'id' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_mail_index_with_title_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        SubscriptionType::factory(2)->create();
        $mail = Mail::factory()->create(['title' => 'Test mail']);
        $mail2 = Mail::factory()->create(['title' => 'Test mail 2']);
        $anotherMail = Mail::factory()->create(['title' => 'Test another mail']);
        $this->assertNotEquals($mail->title, $anotherMail->title);
        $data = [
            'title' => $mail->title,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('mail.index');
        $response->assertSeeText('Рассылки');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$mail->id}\"");
        $response->assertSeeHtml("data-title=\"{$mail->title}\"");
        $response->assertSeeHtml("data-id=\"{$mail2->id}\"");
        $response->assertSeeHtml("data-title=\"{$mail2->title}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMail->id}\"");
        $response->assertDontSeeHtml("data-title=\"{$anotherMail->title}\"");
    }

    public function test_a_mail_index_with_invalid_types_of_title_cannot_be_viewed(): void
    {
        $data = [
            'title' => ['test'],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_mail_index_with_subscription_types_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        SubscriptionType::factory()->create(['title' => 'Test subscription type']);
        SubscriptionType::factory()->create(['title' => 'Test subscription type 2']);
        SubscriptionType::factory()->create(['title' => 'Test another subscription type']);
        $mail = Mail::factory()->create(['subscription_type_id' => 1]);
        $mail2 = Mail::factory()->create(['subscription_type_id' => 2]);
        $anotherMail = Mail::factory()->create(['subscription_type_id' => 3]);
        $this->assertNotEquals($mail->subscription_type_id, $anotherMail->subscription_type_id);
        $this->assertNotEquals($mail2->subscription_type_id, $anotherMail->subscription_type_id);
        $data = [
            'subscription_types' => [$mail->subscription_type_id, $mail2->subscription_type_id],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('mail.index');
        $response->assertSeeText('Рассылки');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$mail->id}\"");
        $response->assertSeeHtml("data-subscriptionType=\"{$mail->subscriptionType->title}\"");
        $response->assertSeeHtml("data-id=\"{$mail2->id}\"");
        $response->assertSeeHtml("data-subscriptionType=\"{$mail2->subscriptionType->title}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMail->id}\"");
        $response->assertDontSeeHtml("data-subscriptionType=\"{$anotherMail->subscriptionType->title}\"");
    }

    public function test_a_mail_index_with_invalid_types_of_subscription_types_cannot_be_viewed(): void
    {
        $data = [
            'subscription_types' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_mail_index_with_send_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherMailMin = Mail::factory()->create(['send_at' => '2025-01-01 12:00:00']);
        $mailFrom = Mail::factory()->create(['send_at' => '2025-02-01 12:00:00']);
        $mailBetween = Mail::factory()->create(['send_at' => '2025-03-01 12:00:00']);
        $mailTo = Mail::factory()->create(['send_at' => '2025-04-01 12:00:00']);
        $anotherMailMax = Mail::factory()->create(['send_at' => '2025-05-01 12:00:00']);
        $sendDateFrom = date('Y-m-d', strtotime($mailFrom->send_at));
        $sendDateTo = date('Y-m-d', strtotime($mailTo->send_at));
        $data = [
            'send_at' => [$sendDateFrom, $sendDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('mail.index');
        $response->assertSeeText('Рассылки');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$mailFrom->id}\"");
        $response->assertSeeHtml("data-send_at=\"{$mailFrom->send_at}\"");
        $response->assertSeeHtml("data-id=\"{$mailBetween->id}\"");
        $response->assertSeeHtml("data-send_at=\"{$mailBetween->send_at}\"");
        $response->assertSeeHtml("data-id=\"{$mailTo->id}\"");
        $response->assertSeeHtml("data-send_at=\"{$mailTo->send_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMailMin->id}\"");
        $response->assertDontSeeHtml("data-send_at=\"{$anotherMailMin->send_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMailMax->id}\"");
        $response->assertDontSeeHtml("data-send_at=\"{$anotherMailMax->send_at}\"");
    }

    public function test_a_mail_index_with_invalid_types_of_send_at_cannot_be_viewed(): void
    {
        $data = [
            'send_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_mail_index_with_sent_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherMailMin = Mail::factory()->create(['sent_at' => '2025-01-01 12:00:00']);
        $mailFrom = Mail::factory()->create(['sent_at' => '2025-02-01 12:00:00']);
        $mailBetween = Mail::factory()->create(['sent_at' => '2025-03-01 12:00:00']);
        $mailTo = Mail::factory()->create(['sent_at' => '2025-04-01 12:00:00']);
        $anotherMailMax = Mail::factory()->create(['sent_at' => '2025-05-01 12:00:00']);
        $sentDateFrom = date('Y-m-d', strtotime($mailFrom->sent_at));
        $sentDateTo = date('Y-m-d', strtotime($mailTo->sent_at));
        $data = [
            'sent_at' => [$sentDateFrom, $sentDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('mail.index');
        $response->assertSeeText('Рассылки');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$mailFrom->id}\"");
        $response->assertSeeHtml("data-sent_at=\"{$mailFrom->sent_at}\"");
        $response->assertSeeHtml("data-id=\"{$mailBetween->id}\"");
        $response->assertSeeHtml("data-sent_at=\"{$mailBetween->sent_at}\"");
        $response->assertSeeHtml("data-id=\"{$mailTo->id}\"");
        $response->assertSeeHtml("data-sent_at=\"{$mailTo->sent_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMailMin->id}\"");
        $response->assertDontSeeHtml("data-sent_at=\"{$anotherMailMin->sent_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMailMax->id}\"");
        $response->assertDontSeeHtml("data-sent_at=\"{$anotherMailMax->sent_at}\"");
    }

    public function test_a_mail_index_with_invalid_types_of_sent_at_cannot_be_viewed(): void
    {
        $data = [
            'sent_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_mail_index_with_created_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherMailMin = Mail::factory()->create(['created_at' => '2025-01-01 12:00:00']);
        $mailFrom = Mail::factory()->create(['created_at' => '2025-02-01 12:00:00']);
        $mailBetween = Mail::factory()->create(['created_at' => '2025-03-01 12:00:00']);
        $mailTo = Mail::factory()->create(['created_at' => '2025-04-01 12:00:00']);
        $anotherMailMax = Mail::factory()->create(['created_at' => '2025-05-01 12:00:00']);
        $createdDateFrom = date('Y-m-d', $mailFrom->created_at->timestamp);
        $createdDateTo = date('Y-m-d', $mailTo->created_at->timestamp);
        $data = [
            'created_at' => [$createdDateFrom, $createdDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('mail.index');
        $response->assertSeeText('Рассылки');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$mailFrom->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$mailFrom->created_at}\"");
        $response->assertSeeHtml("data-id=\"{$mailBetween->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$mailBetween->created_at}\"");
        $response->assertSeeHtml("data-id=\"{$mailTo->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$mailTo->created_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMailMin->id}\"");
        $response->assertDontSeeHtml("data-created_at=\"{$anotherMailMin->created_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMailMax->id}\"");
        $response->assertDontSeeHtml("data-created_at=\"{$anotherMailMax->created_at}\"");
    }

    public function test_a_mail_index_with_invalid_types_of_created_at_cannot_be_viewed(): void
    {
        $data = [
            'created_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_mail_index_with_updated_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherMailMin = Mail::factory()->create(['updated_at' => '2025-01-01 12:00:00']);
        $mailFrom = Mail::factory()->create(['updated_at' => '2025-02-01 12:00:00']);
        $mailBetween = Mail::factory()->create(['updated_at' => '2025-03-01 12:00:00']);
        $mailTo = Mail::factory()->create(['updated_at' => '2025-04-01 12:00:00']);
        $anotherMailMax = Mail::factory()->create(['updated_at' => '2025-05-01 12:00:00']);
        $updatedDateFrom = date('Y-m-d', $mailFrom->updated_at->timestamp);
        $updatedDateTo = date('Y-m-d', $mailTo->updated_at->timestamp);
        $data = [
            'updated_at' => [$updatedDateFrom, $updatedDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('mail.index');
        $response->assertSeeText('Рассылки');
        $response->assertSeeHtml($this->getCreateUri());
        $response->assertSeeText('Добавить');
        $response->assertSeeHtml("data-id=\"{$mailFrom->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$mailFrom->updated_at}\"");
        $response->assertSeeHtml("data-id=\"{$mailBetween->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$mailBetween->updated_at}\"");
        $response->assertSeeHtml("data-id=\"{$mailTo->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$mailTo->updated_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMailMin->id}\"");
        $response->assertDontSeeHtml("data-updated_at=\"{$anotherMailMin->updated_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherMailMax->id}\"");
        $response->assertDontSeeHtml("data-updated_at=\"{$anotherMailMax->updated_at}\"");
    }

    public function test_a_mail_index_with_invalid_types_of_updated_at_cannot_be_viewed(): void
    {
        $data = [
            'updated_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }
}
