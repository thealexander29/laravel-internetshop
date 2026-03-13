<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Shipping;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Shipping>
 */
class ShippingFactory extends Factory
{
    public function definition(): array
    {
        $shippings = array_keys(Order::getShippings());
        $code = Shipping::query()->count() < count($shippings)
            ? $this->faker->unique()->randomElement($shippings)
            : $this->faker->unique()->word;
        return [
            'title' => $this->faker->word,
            'code'  => $code,
        ];
    }
}
