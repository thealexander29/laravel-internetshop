<?php

namespace Database\Factories;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Banner>
 */
class BannerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'       => $this->faker->word,
            'image'       => $this->faker->imageUrl(),
            'content'     => $this->faker->text(30),
            'button_text' => $this->faker->word,
            'button_url'  => $this->faker->url(),
            'product_id'  => Product::query()->count() > 0 ? Product::query()->get()->random()->id : null,
            'category_id' => Category::query()->count() > 0 ? Category::query()->get()->random()->id : null,
            'type'        => $this->faker->randomElement(Banner::getTypes()),
            'active'      => $this->faker->boolean(),
            'sort'        => $this->faker->numberBetween(-1000, 1000),
        ];
    }
}
