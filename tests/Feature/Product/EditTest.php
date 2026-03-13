<?php

namespace Tests\Feature\Product;

use App\Models\Category;
use App\Models\Color;
use App\Models\Group;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EditTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_can_be_edited_by_admin(): void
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
        $response = $this->actingAsAdmin()->get($this->getEditUri($product->id));
        $response->assertOk();
        $response->assertViewIs('product.edit');
        $response->assertViewHas('product', $product);
        $response->assertSeeText('Редактировать продукт');
        $response->assertSeeHtml($this->getUpdateUri($category->id));
        $response->assertSeeHtml('Редактировать');
        $response->assertSeeHtml('title');
        $response->assertSeeHtml('description');
        $response->assertSeeHtml('content');
        $response->assertSeeHtml('sku');
        $response->assertSeeHtml('price');
        $response->assertSeeHtml('old_price');
        $response->assertSeeHtml('count');
        $response->assertSeeHtml('new');
        $response->assertSeeHtml('hit');
        $response->assertSeeHtml('active');
        $response->assertSeeHtml('sort');
        $response->assertSeeHtml('preview_image');
        $response->assertSeeHtml('product_images');
        $response->assertSeeHtml('category_id');
        $response->assertSeeHtml('tag_ids');
        $response->assertSeeHtml('color_ids');
        $response->assertSeeHtml('group_id');
        $response->assertSeeHtml($product->title);
        $response->assertSeeHtml($product->description);
        $response->assertSeeHtml($product->content);
        $response->assertSeeHtml($product->sku);
        $response->assertSeeHtml($product->price);
        $response->assertSeeHtml($product->old_price);
        $response->assertSeeHtml($product->count);
        $response->assertSeeHtml($product->new);
        $response->assertSeeHtml($product->hit);
        $response->assertSeeHtml($product->active);
        $response->assertSeeHtml($product->sort);
        $response->assertSeeHtml($product->preview_image);
        $response->assertSeeHtml($product->productImages->pluck('file_path')->toArray());
        $response->assertSeeHtml($product->category->title);
        $response->assertSeeText($product->tags->pluck('title')->toArray());
        $response->assertSeeText($product->colors->pluck('title')->toArray());
        $response->assertSeeHtml($product->group->title);
    }

    public function test_a_product_cannot_be_edited_by_guest(): void
    {
        $product = Product::factory()->create();
        $response = $this->get($this->getEditUri($product->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_product_cannot_be_edited_by_user(): void
    {
        $product = Product::factory()->create();
        $response = $this->actingAsUser()->get($this->getEditUri($product->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_product_with_invalid_type_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri('test'));
        $response->assertNotFound();
    }

    public function test_a_product_with_invalid_value_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri(10));
        $response->assertNotFound();
    }
}
