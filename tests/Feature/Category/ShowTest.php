<?php

namespace Category;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Category\TestCase;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_category_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        Category::query()->create([
            'title' => 'Parent category',
            'code'  => 'parent_category',
        ]);
        $category = Category::factory()->create([
            'parent_id' => 1,
        ]);
        $response = $this->actingAsAdmin()->get($this->getShowUri($category->id));
        $response->assertOk();
        $response->assertViewIs('category.show');
        $response->assertViewHas('category', $category);
        $response->assertSeeText($category->id);
        $response->assertSeeText($category->title);
        $response->assertSeeText($category->code);
        $response->assertSeeHtml($category->preview_image);
        $response->assertSeeHtml($category->background_image);
        $response->assertSeeText($category->activeTitle);
        $response->assertSeeText($category->sort);
        $response->assertSeeText($category->parent->title);
        $response->assertSeeText($category->created_at);
        $response->assertSeeText($category->updated_at);
        $response->assertSeeText($category->products->pluck('title')->toArray());
        $response->assertSeeText($category->banners->pluck('title')->toArray());
        $response->assertSeeText($category->children->pluck('title')->toArray());
    }

    public function test_a_category_show_cannot_be_viewed_by_guest(): void
    {
        $category = Category::factory()->create();
        $response = $this->get($this->getShowUri($category->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_category_show_cannot_be_viewed_by_user(): void
    {
        $category = Category::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($category->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_category_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_category_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }
}
