<?php

namespace Tests\Unit\Models;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_image_is_model(): void
    {
        Product::factory()->create();
        $productImage = ProductImage::factory()->create();
        $this->assertInstanceOf(ProductImage::class, $productImage);
    }

    public function test_a_product_image_can_get_image_url_attribute(): void
    {
        Product::factory()->create();
        $productImage = ProductImage::factory()->create();
        $this->assertEquals(url("storage/{$productImage->file_path}"), $productImage->imageUrl);
    }
}
