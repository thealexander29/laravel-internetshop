<?php

namespace Tests\Feature\Product;

use App\Models\Category;
use App\Models\Color;
use App\Models\Group;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Product\TestCase;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $group = Group::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'group_id'    => $group->id,
        ]);
        $tags = Tag::factory(2)->create();
        $tagsIds = $tags->pluck('id')->toArray();
        $product->tags()->attach($tagsIds);
        $colors = Color::factory(2)->create();
        $colorIds = $colors->pluck('id')->toArray();
        $product->colors()->attach($colorIds);
        ProductImage::factory(2)->create([
            'product_id' => $product->id,
        ]);
        $response = $this->actingAsAdmin()->get($this->getShowUri($product->id));
        $response->assertOk();
        $response->assertViewIs('product.show');
        $response->assertViewHas('product', $product);
        $response->assertSeeHtml($this->getEditUri($product->id));
        $response->assertSeeText('Редактировать');
        $response->assertSeeHtml($this->getDeleteUri($product->id));
        $response->assertSeeHtml('Удалить');
        $response->assertSeeText($product->id);
        $response->assertSeeText($product->title);
        $response->assertSeeText($product->description);
        $response->assertSeeText($product->content);
        $response->assertSeeText($product->sku);
        $response->assertSeeText($product->price);
        $response->assertSeeText($product->old_price);
        $response->assertSeeText($product->count);
        $response->assertSeeHtml($product->preview_image);
        $response->assertSeeHtml($product->productImages->pluck('file_path')->toArray());
        $response->assertSeeText($product->newTitle);
        $response->assertSeeText($product->hitTitle);
        $response->assertSeeText($product->activeTitle);
        $response->assertSeeText($product->sort);
        $response->assertSeeText($product->category->title);
        $response->assertSeeText($product->tags->pluck('title')->toArray());
        $response->assertSeeText($product->colors->pluck('title')->toArray());
        $response->assertSeeText($product->group->title);
        $response->assertSeeText($product->created_at);
        $response->assertSeeText($product->updated_at);
    }

    public function test_a_product_show_cannot_be_viewed_by_guest(): void
    {
        $product = Product::factory()->create();
        $response = $this->get($this->getShowUri($product->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_product_show_cannot_be_viewed_by_user(): void
    {
        $product = Product::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($product->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_product_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_product_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }
}
