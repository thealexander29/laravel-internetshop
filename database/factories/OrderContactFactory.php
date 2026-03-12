<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderContact>
 */
class OrderContactFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id'   => Order::query()->get()->random()->id,
            'name'       => $this->faker->word,
            'surname'    => $this->faker->word,
            'patronymic' => $this->faker->word,
            'email'      => $this->faker->safeEmail(),
            'address'    => $this->faker->streetAddress,
        ];
    }
}
