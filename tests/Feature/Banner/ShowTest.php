<?php

namespace Tests\Feature\Banner;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_banner_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $product = Product::factory()->create();
        $banner = Banner::factory()->create([
            'product_id'  => $product->id,
            'category_id' => $category->id,
        ]);
        $response = $this->actingAsAdmin()->get($this->getShowUri($banner->id));
        $response->assertOk();
        $response->assertViewIs('banner.show');
        $response->assertViewHas('banner', $banner);
        $response->assertSeeHtml($this->getEditUri($banner->id));
        $response->assertSeeText('Редактировать');
        $response->assertSeeHtml($this->getDeleteUri($banner->id));
        $response->assertSeeHtml('Удалить');
        $response->assertSeeText($banner->id);
        $response->assertSeeText($banner->title);
        $response->assertSeeHtml($banner->image);
        $response->assertSeeText($banner->content);
        $response->assertSeeText($banner->button_text);
        $response->assertSeeText($banner->button_url);
        $response->assertSeeText($banner->product->title);
        $response->assertSeeText($banner->category->title);
        $response->assertSeeText($banner->type);
        $response->assertSeeText($banner->activeTitle);
        $response->assertSeeText($banner->sort);
        $response->assertSeeText($banner->created_at);
        $response->assertSeeText($banner->updated_at);
    }

    public function test_a_banner_show_cannot_be_viewed_by_guest(): void
    {
        $banner = Banner::factory()->create();
        $response = $this->get($this->getShowUri($banner->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_banner_show_cannot_be_viewed_by_user(): void
    {
        $banner = Banner::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($banner->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_banner_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_banner_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }
}
