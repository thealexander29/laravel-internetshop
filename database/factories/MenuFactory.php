<?php

namespace Database\Factories;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Menu>
 */
class MenuFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'     => $this->faker->word,
            'url'       => $this->faker->url(),
            'type'      => $this->faker->randomElement(Menu::getTypes()),
            'active'    => $this->faker->boolean(),
            'sort'      => $this->faker->numberBetween(-1000, 1000),
            'parent_id' => Menu::query()->count() > 0 ? Menu::query()->get()->random()->id : null,
        ];
    }
}
