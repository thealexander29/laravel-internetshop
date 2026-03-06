<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Color;
use App\Models\Group;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $price = $this->faker->numberBetween(1, 5000);
        return [
            'title'         => $this->faker->word,
            'description'   => $this->faker->sentence(5),
            'content'       => $this->faker->text,
            'sku'           => $this->faker->unique()->word(),
            'preview_image' => $this->faker->imageUrl(),
            'price'         => $price,
            'old_price'     => $this->faker->numberBetween($price, 6000),
            'count'         => $this->faker->numberBetween(0, 100),
            'new'           => $this->faker->boolean,
            'hit'           => $this->faker->boolean,
            'active'        => $this->faker->boolean,
            'sort'          => $this->faker->numberBetween(-1000, 1000),
            'category_id'   => Category::query()->count() > 0 ? Category::query()->get()->random()->id : null,
            'group_id'      => Group::query()->count() > 0 ? Group::query()->get()->random()->id : null,
        ];
    }
}
