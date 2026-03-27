<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Color>
 */
class ColorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'     => $this->faker->word,
            'rgb_value' => str_replace('#', '', $this->faker->hexColor),
        ];
    }
}
