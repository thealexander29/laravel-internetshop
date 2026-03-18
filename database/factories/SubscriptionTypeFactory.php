<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SubscriptionType>
 */
class SubscriptionTypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->word,
            'code'  => $this->faker->unique()->word(),
        ];
    }
}
