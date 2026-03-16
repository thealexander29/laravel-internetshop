<?php

namespace Tests\Feature\Banner;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EditTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_banner_can_be_edited_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $product = Product::factory()->create();
        $banner = Banner::factory()->create([
            'product_id'  => $product->id,
            'category_id' => $category->id,
        ]);
        $response = $this->actingAsAdmin()->get($this->getEditUri($banner->id));
        $response->assertOk();
        $response->assertViewIs('banner.edit');
        $response->assertViewHas('banner', $banner);
        $response->assertSeeText('Редактировать баннер');
        $response->assertSeeHtml($this->getUpdateUri($banner->id));
        $response->assertSeeHtml('Редактировать');
        $response->assertSeeHtml('title');
        $response->assertSeeHtml('image');
        $response->assertSeeHtml('content');
        $response->assertSeeHtml('button_text');
        $response->assertSeeHtml('button_url');
        $response->assertSeeHtml('product_id');
        $response->assertSeeHtml('category_id');
        $response->assertSeeHtml('type');
        $response->assertSeeHtml('active');
        $response->assertSeeHtml('sort');
        $response->assertSeeHtml($banner->title);
        $response->assertSeeHtml($banner->image);
        $response->assertSeeHtml($banner->content);
        $response->assertSeeHtml($banner->button_text);
        $response->assertSeeHtml($banner->button_url);
        $response->assertSeeHtml($banner->product->title);
        $response->assertSeeHtml($banner->category->title);
        $response->assertSeeHtml($banner->type);
        $response->assertSeeHtml($banner->active);
        $response->assertSeeHtml($banner->sort);
    }

    public function test_a_banner_cannot_be_edited_by_guest(): void
    {
        $banner = Banner::factory()->create();
        $response = $this->get($this->getEditUri($banner->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_banner_cannot_be_edited_by_user(): void
    {
        $banner = Banner::factory()->create();
        $response = $this->actingAsUser()->get($this->getEditUri($banner->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_banner_with_invalid_type_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri('test'));
        $response->assertNotFound();
    }

    public function test_a_banner_with_invalid_value_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri(10));
        $response->assertNotFound();
    }
}
