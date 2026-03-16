<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductReview>
 */
class ProductReviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::query()->get()->random()->id,
            'user_id'    => User::query()->get()->random()->id,
            'user_name'  => $this->faker->word,
            'rating'     => $this->faker->numberBetween(1, 5),
            'title'      => $this->faker->word,
            'review'     => $this->faker->text,
            'active'     => $this->faker->boolean,
        ];
    }
}
