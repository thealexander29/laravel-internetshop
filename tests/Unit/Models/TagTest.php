<?php

namespace Tests\Unit\Models;

use App\Models\Tag;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TagTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_tag_is_model(): void
    {
        $tag = Tag::factory()->create();
        $this->assertInstanceOf(Tag::class, $tag);
    }

    public function test_a_tag_has_products(): void
    {
        $tag = Tag::factory()->create();
        Product::factory(2)->create();
        $products = Product::all();
        $productIds = $products->pluck('id')->toArray();
        $tag->products()->attach($productIds);
        $this->assertEquals($productIds, $tag->products->pluck('id')->toArray());
        $this->assertInstanceOf(Collection::class, $tag->products);
    }
}
