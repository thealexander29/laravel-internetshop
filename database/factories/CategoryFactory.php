<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'            => $this->faker->word,
            'code'             => $this->faker->unique()->word(),
            'preview_image'    => $this->faker->imageUrl(),
            'background_image' => $this->faker->imageUrl(),
            'active'           => $this->faker->boolean(),
            'sort'             => $this->faker->numberBetween(-1000, 1000),
            'parent_id'        => Category::query()->count() > 0 ? Category::query()->get()->random()->id : null,
        ];
    }
}
