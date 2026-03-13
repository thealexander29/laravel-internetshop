<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    public function definition(): array
    {
        $payments = array_keys(Order::getPayments());
        $code = Payment::query()->count() < count($payments)
            ? $this->faker->unique()->randomElement($payments)
            : $this->faker->unique()->word;
        return [
            'title' => $this->faker->word,
            'code'  => $code,
        ];
    }
}
