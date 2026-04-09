<?php

namespace Tests\Unit\Models;

use App\Models\Tag;
use App\Models\ProductTag;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTagTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_tag_is_model(): void
    {
        $product = Product::factory()->create();
        $tag = Tag::factory()->create();
        $productTag = ProductTag::create([
            'product_id' => $product->id,
            'tag_id'     => $tag->id,
        ]);
        $this->assertInstanceOf(ProductTag::class, $productTag);
    }
}
