<?php

namespace Category;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Category\TestCase;

class EditTest extends TestCase
{
    use RefreshDatabase;
    private const URI_TEMPLATE = '/admin/categories/{id}/edit';

    private function getUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::URI_TEMPLATE);
    }

    public function test_a_category_can_be_edited_by_admin(): void
    {
        $this->withoutExceptionHandling();
        Category::query()->create([
            'title' => 'Parent category',
            'code'  => 'parent_category',
        ]);
        $category = Category::factory()->create([
            'parent_id' => 1,
        ]);
        $response = $this->actingAsAdmin()->get($this->getUri($category->id));
        $response->assertOk();
        $response->assertViewIs('category.edit');
        $response->assertSeeText('Редактировать категорию');
        $response->assertSeeHtml('title');
        $response->assertSeeHtml('code');
        $response->assertSeeHtml('preview_image');
        $response->assertSeeHtml('background_image');
        $response->assertSeeHtml('active');
        $response->assertSeeHtml('sort');
        $response->assertSeeHtml('parent_id');
        $response->assertSeeHtml($category->title);
        $response->assertSeeHtml($category->code);
        $response->assertSeeHtml($category->preview_image);
        $response->assertSeeHtml($category->background_image);
        $response->assertSeeHtml($category->active);
        $response->assertSeeHtml($category->sort);
        $response->assertSeeHtml($category->parent->title);
    }

    public function test_a_category_cannot_be_edited_by_guest(): void
    {
        $category = Category::factory()->create();
        $response = $this->get($this->getUri($category->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_category_cannot_be_edited_by_user(): void
    {
        $category = Category::factory()->create();
        $response = $this->actingAsUser()->get($this->getUri($category->id));
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_category_with_invalid_type_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getUri('test'));
        $response->assertNotFound();
    }

    public function test_a_category_with_invalid_value_of_id_cannot_be_edited(): void
    {
        $response = $this->actingAsAdmin()->get($this->getUri(10));
        $response->assertNotFound();
    }
}
