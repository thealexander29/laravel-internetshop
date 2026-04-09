<?php

namespace Tests\Unit\Models;

use App\Models\Color;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ColorTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_color_is_model(): void
    {
        $color = Color::factory()->create();
        $this->assertInstanceOf(Color::class, $color);
    }

    public function test_a_color_has_products(): void
    {
        $color = Color::factory()->create();
        Product::factory(2)->create();
        $products = Product::all();
        $productIds = $products->pluck('id')->toArray();
        $color->products()->attach($productIds);
        $this->assertEquals($productIds, $color->products->pluck('id')->toArray());
        $this->assertInstanceOf(Collection::class, $color->products);
    }
}
