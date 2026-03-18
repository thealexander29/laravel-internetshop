<?php

namespace Database\Factories;

use App\Models\SubscriptionType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Mail>
 */
class MailFactory extends Factory
{
    public function definition(): array
    {
        $subscriptionTypeId = SubscriptionType::query()->count() > 0
            ? SubscriptionType::query()->get()->random()->id
            : null;
        return [
            'title'                => $this->faker->word,
            'content'              => $this->faker->text(30),
            'subscription_type_id' => $subscriptionTypeId,
            'send_at'              => now(),
            'sent_at'              => now(),
        ];
    }
}
