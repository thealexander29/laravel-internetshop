<?php

namespace Tests\Feature\API\User;

use App\Models\Subscription;
use App\Models\SubscriptionType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_show_can_be_viewed_by_auth_user(): void
    {
        $this->withoutExceptionHandling();
        $createdUser = User::factory()->create();
        $user = User::query()->find($createdUser->id);
        $jsonUser = [
            'id'                 => $user->id,
            'name'               => $user->name,
            'surname'            => $user->surname,
            'patronymic'         => $user->patronymic,
            'email'              => $user->email,
            'age'                => $user->age,
            'gender'             => $user->gender,
            'genderTitle'        => $user->genderTitle,
            'address'            => $user->address,
            'balance'            => $user->balance,
            'genders'            => [
                [
                    'id'    => User::GENDER_MALE,
                    'title' => 'Мужской',
                ],
                [
                    'id'    => User::GENDER_FEMALE,
                    'title' => 'Женский',
                ],
            ],
            'subscriptions'      => $user->getSubscriptions(),
            'subscription_types' => $user->getSubscriptionTypes(),
        ];
        $response = $this->actingAs($user)->getJson($this->getShowUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => $jsonUser,
        ]);
    }

    public function test_a_user_show_cannot_be_viewed_by_guest(): void
    {
        User::factory()->create();
        $response = $this->getJson($this->getShowUri());
        $response->assertUnauthorized();
    }

    public function test_a_user_show_cannot_be_viewed_by_not_verified_user(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);
        $response = $this->actingAs($user)->getJson($this->getShowUri());
        $response->assertForbidden();
    }

    public function test_a_user_show_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $createdUser = User::factory()->create();
        $user = User::query()->find($createdUser->id);
        $subscriptionType = SubscriptionType::factory()->create();
        Subscription::factory()->create([
            'email'                => $user->email,
            'subscription_type_id' => $subscriptionType->id,
        ]);
        $response = $this->actingAs($user)->getJson($this->getShowUri());
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonUser($user),
        ]);
    }

    public function test_a_user_show_can_be_cached(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $subscriptionType = SubscriptionType::factory()->create();
        Subscription::factory()->create([
            'email'                => $user->email,
            'subscription_type_id' => $subscriptionType->id,
        ]);
        $subscriptionTypeIndexCacheKey = $this->getSubscriptionTypeIndexCacheKey();
        $subscriptionTypeShowByIdCacheKey = $this->getSubscriptionTypeShowByIdCacheKey($subscriptionType->id);
        $this->assertEmpty(Cache::get($subscriptionTypeIndexCacheKey));
        $this->assertEmpty(Cache::get($subscriptionTypeShowByIdCacheKey));
        $response = $this->actingAs($user)->getJson($this->getShowUri());
        $response->assertOk();
        $this->assertNotEmpty(Cache::get($subscriptionTypeIndexCacheKey));
        $this->assertNotEmpty(Cache::get($subscriptionTypeShowByIdCacheKey));
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($subscriptionTypeIndexCacheKey));
        $this->assertEmpty(Cache::get($subscriptionTypeShowByIdCacheKey));
    }
}
