<?php

namespace Tests\Feature\Subscription;

use App\Models\Subscription;
use App\Models\SubscriptionType;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_subscription_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $subscriptions = Subscription::factory(10)->create();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('subscription.index');
        $response->assertSeeText('Подписки');
        $response->assertSeeText($subscriptions->pluck('id')->toArray());
        $response->assertSeeText($subscriptions->pluck('email')->toArray());
        $response->assertSeeText($subscriptions->pluck('subscription_type_id')->toArray());
        $response->assertSeeText($subscriptions->pluck('created_at')->toArray());
        $response->assertSeeText($subscriptions->pluck('updated_at')->toArray());
    }

    public function test_a_subscription_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_subscription_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_subscription_index_with_empty_subscriptions_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertViewIs('subscription.index');
        $response->assertSeeText('Результаты не найдены');
    }

    public function test_a_subscription_index_with_full_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        SubscriptionType::factory(5)->create();
        Subscription::factory(20)->create();
        $page = 1;
        $perPage = 1;
        $sort = 'email';
        $order = 'asc';
        $subscription = Subscription::query()->find(5);
        $createdDate = date('Y-m-d', $subscription->created_at->timestamp);
        $updatedDate = date('Y-m-d', $subscription->updated_at->timestamp);
        $data = [
            'page'               => $page,
            'per_page'           => $perPage,
            'sort'               => $sort,
            'order'              => $order,
            'id'                 => $subscription->id,
            'email'              => $subscription->email,
            'subscription_types' => [$subscription->subscription_type_id],
            'created_at'         => [$createdDate, $createdDate],
            'updated_at'         => [$updatedDate, $updatedDate],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('subscription.index');
        $response->assertSeeText('Подписки');
        $filter = Subscription::getFilter($data);
        $subscriptions = Subscription::query()->orderBy($sort, $order)->filter($filter)->paginate($perPage, page: $page);
        $this->assertEquals($subscriptions->pluck('id')->toArray(), [$subscription->id]);
        $response->assertSeeText($subscriptions->pluck('id')->toArray());
        $response->assertSeeText($subscriptions->pluck('email')->toArray());
        $response->assertSeeText($subscriptions->pluck('subscription_type_id')->toArray());
        $response->assertSeeText($subscriptions->pluck('created_at')->toArray());
        $response->assertSeeText($subscriptions->pluck('updated_at')->toArray());
    }

    public function test_a_subscription_index_with_page_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Subscription::factory(20)->create();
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
        $response->assertViewIs('subscription.index');
        $response->assertSeeText('Подписки');
        $subscriptions = Subscription::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeText($subscriptions->pluck('id')->toArray());
        $response->assertSeeText($subscriptions->pluck('email')->toArray());
    }

    public function test_a_subscription_index_with_invalid_types_of_page_data_cannot_be_viewed(): void
    {
        Subscription::factory(20)->create();
        $data = [
            'page'     => 'test',
            'per_page' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_subscription_index_with_invalid_values_of_page_data_cannot_be_viewed(): void
    {
        Subscription::factory(20)->create();
        $data = [
            'page'     => -1,
            'per_page' => -1,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_subscription_index_with_sort_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Subscription::factory(20)->create();
        $page = 1;
        $perPage = 10;
        $sort = 'email';
        $order = 'asc';
        $data = [
            'page'     => $page,
            'per_page' => $perPage,
            'sort'     => $sort,
            'order'    => $order,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('subscription.index');
        $response->assertSeeText('Подписки');
        $subscriptions = Subscription::query()->orderBy($sort, $order)->paginate($perPage, page: $page);
        $response->assertSeeTextInOrder($subscriptions->pluck('id')->toArray());
        $response->assertSeeTextInOrder($subscriptions->pluck('email')->toArray());
    }

    public function test_a_subscription_index_with_invalid_types_of_sort_data_cannot_be_viewed(): void
    {
        Subscription::factory(20)->create();
        $data = [
            'sort'  => 123,
            'order' => 123,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_subscription_index_with_invalid_values_of_sort_data_cannot_be_viewed(): void
    {
        Subscription::factory(20)->create();
        $data = [
            'sort'  => 'test',
            'order' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_subscription_index_with_id_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $subscription = Subscription::factory()->create();
        $anotherSubscription = Subscription::factory()->create();
        $this->assertNotEquals($subscription->id, $anotherSubscription->id);
        $data = [
            'id' => $subscription->id,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('subscription.index');
        $response->assertSeeText('Подписки');
        $response->assertSeeHtml("data-id=\"{$subscription->id}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherSubscription->id}\"");
    }

    public function test_a_subscription_index_with_invalid_types_of_id_cannot_be_viewed(): void
    {
        $data = [
            'id' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_subscription_index_with_email_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $subscription = Subscription::factory()->create(['email' => 'test_subscription@test.ru']);
        $subscription2 = Subscription::factory()->create(['email' => 'test_subscription@test.ru2']);
        $anotherSubscription = Subscription::factory()->create(['email' => 'test_another_subscription@test.ru']);
        $this->assertNotEquals($subscription->email, $anotherSubscription->email);
        $data = [
            'email' => $subscription->email,
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('subscription.index');
        $response->assertSeeText('Подписки');
        $response->assertSeeHtml("data-id=\"{$subscription->id}\"");
        $response->assertSeeHtml("data-email=\"{$subscription->email}\"");
        $response->assertSeeHtml("data-id=\"{$subscription2->id}\"");
        $response->assertSeeHtml("data-email=\"{$subscription2->email}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherSubscription->id}\"");
        $response->assertDontSeeHtml("data-email=\"{$anotherSubscription->email}\"");
    }

    public function test_a_subscription_index_with_invalid_types_of_email_cannot_be_viewed(): void
    {
        $data = [
            'email' => ['test'],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_subscription_index_with_subscription_types_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        SubscriptionType::factory()->create(['title' => 'Test subscription type']);
        SubscriptionType::factory()->create(['title' => 'Test subscription type 2']);
        SubscriptionType::factory()->create(['title' => 'Test another subscription type']);
        $subscription = Subscription::factory()->create(['subscription_type_id' => 1]);
        $subscription2 = Subscription::factory()->create(['subscription_type_id' => 2]);
        $anotherSubscription = Subscription::factory()->create(['subscription_type_id' => 3]);
        $this->assertNotEquals($subscription->subscription_type_id, $anotherSubscription->subscription_type_id);
        $this->assertNotEquals($subscription2->subscription_type_id, $anotherSubscription->subscription_type_id);
        $data = [
            'subscription_types' => [$subscription->subscription_type_id, $subscription2->subscription_type_id],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('subscription.index');
        $response->assertSeeText('Подписки');
        $response->assertSeeHtml("data-id=\"{$subscription->id}\"");
        $response->assertSeeHtml("data-subscriptionType=\"{$subscription->subscriptionType->title}\"");
        $response->assertSeeHtml("data-id=\"{$subscription2->id}\"");
        $response->assertSeeHtml("data-subscriptionType=\"{$subscription2->subscriptionType->title}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherSubscription->id}\"");
        $response->assertDontSeeHtml("data-subscriptionType=\"{$anotherSubscription->subscriptionType->title}\"");
    }

    public function test_a_subscription_index_with_invalid_types_of_subscription_types_cannot_be_viewed(): void
    {
        $data = [
            'subscription_types' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_subscription_index_with_created_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherSubscriptionMin = Subscription::factory()->create(['created_at' => '2025-01-01 12:00:00']);
        $subscriptionFrom = Subscription::factory()->create(['created_at' => '2025-02-01 12:00:00']);
        $subscriptionBetween = Subscription::factory()->create(['created_at' => '2025-03-01 12:00:00']);
        $subscriptionTo = Subscription::factory()->create(['created_at' => '2025-04-01 12:00:00']);
        $anotherSubscriptionMax = Subscription::factory()->create(['created_at' => '2025-05-01 12:00:00']);
        $createdDateFrom = date('Y-m-d', $subscriptionFrom->created_at->timestamp);
        $createdDateTo = date('Y-m-d', $subscriptionTo->created_at->timestamp);
        $data = [
            'created_at' => [$createdDateFrom, $createdDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('subscription.index');
        $response->assertSeeText('Подписки');
        $response->assertSeeHtml("data-id=\"{$subscriptionFrom->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$subscriptionFrom->created_at}\"");
        $response->assertSeeHtml("data-id=\"{$subscriptionBetween->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$subscriptionBetween->created_at}\"");
        $response->assertSeeHtml("data-id=\"{$subscriptionTo->id}\"");
        $response->assertSeeHtml("data-created_at=\"{$subscriptionTo->created_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherSubscriptionMin->id}\"");
        $response->assertDontSeeHtml("data-created_at=\"{$anotherSubscriptionMin->created_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherSubscriptionMax->id}\"");
        $response->assertDontSeeHtml("data-created_at=\"{$anotherSubscriptionMax->created_at}\"");
    }

    public function test_a_subscription_index_with_invalid_types_of_created_at_cannot_be_viewed(): void
    {
        $data = [
            'created_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }

    public function test_a_subscription_index_with_updated_at_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $anotherSubscriptionMin = Subscription::factory()->create(['updated_at' => '2025-01-01 12:00:00']);
        $subscriptionFrom = Subscription::factory()->create(['updated_at' => '2025-02-01 12:00:00']);
        $subscriptionBetween = Subscription::factory()->create(['updated_at' => '2025-03-01 12:00:00']);
        $subscriptionTo = Subscription::factory()->create(['updated_at' => '2025-04-01 12:00:00']);
        $anotherSubscriptionMax = Subscription::factory()->create(['updated_at' => '2025-05-01 12:00:00']);
        $updatedDateFrom = date('Y-m-d', $subscriptionFrom->updated_at->timestamp);
        $updatedDateTo = date('Y-m-d', $subscriptionTo->updated_at->timestamp);
        $data = [
            'updated_at' => [$updatedDateFrom, $updatedDateTo],
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertOk();
        $response->assertViewIs('subscription.index');
        $response->assertSeeText('Подписки');
        $response->assertSeeHtml("data-id=\"{$subscriptionFrom->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$subscriptionFrom->updated_at}\"");
        $response->assertSeeHtml("data-id=\"{$subscriptionBetween->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$subscriptionBetween->updated_at}\"");
        $response->assertSeeHtml("data-id=\"{$subscriptionTo->id}\"");
        $response->assertSeeHtml("data-updated_at=\"{$subscriptionTo->updated_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherSubscriptionMin->id}\"");
        $response->assertDontSeeHtml("data-updated_at=\"{$anotherSubscriptionMin->updated_at}\"");
        $response->assertDontSeeHtml("data-id=\"{$anotherSubscriptionMax->id}\"");
        $response->assertDontSeeHtml("data-updated_at=\"{$anotherSubscriptionMax->updated_at}\"");
    }

    public function test_a_subscription_index_with_invalid_types_of_updated_at_cannot_be_viewed(): void
    {
        $data = [
            'updated_at' => 'test',
        ];
        $response = $this->actingAsAdmin()->get($this->getIndexUri() . '?' . http_build_query($data));
        $response->assertRedirect($this->getIndexUri());
    }
}
