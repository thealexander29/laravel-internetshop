<?php

namespace Tests\Feature\API\User;

use App\Models\User;
use Illuminate\Support\Collection;
use stdClass;
use Tests\Feature\API\TestCase as ApiTestCase;

class TestCase extends ApiTestCase
{
    protected const SHOW_URI = '/api/personal';
    protected const UPDATE_URI = '/api/personal';
    protected const UPDATE_PASSWORD_URI = '/api/personal/password';
    protected const SUBSCRIPTION_TYPE_INDEX_CACHE_KEY = 'subscription_type:index';
    protected const SUBSCRIPTION_TYPE_SHOW_BY_ID_CACHE_KEY_TEMPLATE = 'subscription_type:show_by_id:{id}';

    protected function getShowUri(): string
    {
        return self::SHOW_URI;
    }

    protected function getUpdateUri(): string
    {
        return self::UPDATE_URI;
    }

    protected function getUpdatePasswordUri(): string
    {
        return self::UPDATE_PASSWORD_URI;
    }

    protected function getSubscriptionTypeIndexCacheKey(): string
    {
        return self::SUBSCRIPTION_TYPE_INDEX_CACHE_KEY;
    }

    protected function getSubscriptionTypeShowByIdCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::SUBSCRIPTION_TYPE_SHOW_BY_ID_CACHE_KEY_TEMPLATE);
    }

    protected function makeJsonUser(?User $user): ?array
    {
        return $user ? [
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
            'genders'            => $this->makeJsonUserGenders(User::getGendersCollection()),
            'subscriptions'      => $user->getSubscriptions(),
            'subscription_types' => $user->getSubscriptionTypes(),
        ] : null;
    }

    protected function makeJsonUserGenders(Collection $genders): array
    {
        return $genders->map(fn (stdClass $gender) => $this->makeJsonUserGender($gender))->toArray();
    }

    protected function makeJsonUserGender(?stdClass $gender): ?array
    {
        return $gender ? [
            'id'    => $gender->id,
            'title' => $gender->title,
        ] : null;
    }
}
