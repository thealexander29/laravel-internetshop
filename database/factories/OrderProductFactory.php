<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderProduct>
 */
class OrderProductFactory extends Factory
{
    public function definition(): array
    {
        $price = $this->faker->numberBetween(1, 1000);
        $oldPrice = $this->faker->numberBetween($price, 1500);
        $quantity = $this->faker->numberBetween(1, 10);
        $subTotal = $oldPrice * $quantity;
        $discount = ($oldPrice - $price) * $quantity;
        return [
            'order_id'      => Order::query()->get()->random()->id,
            'product_id'    => Product::query()->get()->random()->id,
            'title'         => $this->faker->word,
            'sku'           => $this->faker->word,
            'preview_image' => $this->faker->imageUrl(),
            'price'         => $price,
            'old_price'     => $oldPrice,
            'quantity'      => $quantity,
            'sub_total'     => $subTotal,
            'discount'      => $discount,
            'total'         => $subTotal - $discount,
        ];
    }
}
