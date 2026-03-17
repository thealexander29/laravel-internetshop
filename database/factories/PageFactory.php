<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Page>
 */
class PageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'            => $this->faker->word,
            'code'             => $this->faker->unique()->word(),
            'background_image' => $this->faker->imageUrl(),
            'parent_id'        => Page::query()->count() > 0 ? Page::query()->get()->random()->id : null,
            'content'          => $this->faker->text(30),
        ];
    }
}
