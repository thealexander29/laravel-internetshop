<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Shipping;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        $subTotal = $this->faker->numberBetween(500, 5000);
        $discount = $this->faker->numberBetween(0, 400);
        $delivery = $this->faker->numberBetween(0, 500);
        return [
            'user_id'        => User::query()->get()->random()->id,
            'shipping_id'    => Shipping::query()->get()->random()->id,
            'payment_id'     => Payment::query()->get()->random()->id,
            'sub_total'      => $subTotal,
            'discount'       => $discount,
            'delivery'       => $delivery,
            'total'          => $subTotal + $delivery - $discount,
            'status'         => $this->faker->randomElement(array_keys(Order::getStatuses())),
            'payment_status' => $this->faker->randomElement(array_keys(Order::getPaymentStatuses())),
        ];
    }
}
