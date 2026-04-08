<?php

namespace Models\Traits;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WithBooleanTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_model_can_get_boolean_title_attribute(): void
    {
        $product = Product::factory()->create(['new' => true]);
        $product2 = Product::factory()->create(['new' => false]);
        $this->assertEquals(Product::YES_TITLE, $product->newTitle);
        $this->assertEquals(Product::NO_TITLE, $product2->newTitle);
    }
}
