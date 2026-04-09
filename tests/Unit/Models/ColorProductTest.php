<?php

namespace Tests\Unit\Models;

use App\Models\Color;
use App\Models\ColorProduct;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ColorProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_color_product_is_model(): void
    {
        $product = Product::factory()->create();
        $color = Color::factory()->create();
        $colorProduct = ColorProduct::create([
            'product_id' => $product->id,
            'color_id'   => $color->id,
        ]);
        $this->assertInstanceOf(ColorProduct::class, $colorProduct);
    }
}
