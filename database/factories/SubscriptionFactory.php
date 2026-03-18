<?php

namespace Database\Factories;

use App\Models\SubscriptionType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subscription>
 */
class SubscriptionFactory extends Factory
{
    public function definition(): array
    {
        $subscriptionTypeId = SubscriptionType::query()->count() > 0
            ? SubscriptionType::query()->get()->random()->id
            : null;
        return [
            'email'                => $this->faker->unique()->safeEmail(),
            'code'                 => $this->faker->unique()->word(),
            'subscription_type_id' => $subscriptionTypeId,
        ];
    }
}
