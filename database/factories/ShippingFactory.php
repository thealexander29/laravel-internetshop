<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Shipping>
 */
class ShippingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->word,
            'code'  => $this->faker->unique()->randomElement(array_keys(Order::getShippings())),
        ];
    }
}
