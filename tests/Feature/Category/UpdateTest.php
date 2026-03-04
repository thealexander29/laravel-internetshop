<?php

namespace Category;

use App\Models\Category;
use App\Services\BaseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Category\TestCase;

class UpdateTest extends TestCase
{
    use RefreshDatabase;
    private const URI_TEMPLATE = '/admin/categories/{id}';

    private function getUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::URI_TEMPLATE);
    }

    public function test_a_category_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $data = [
            'title' => 'Test category',
            'code'  => 'invalid',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUri($category->id), $data);
        $response->assertRedirect($this->getShowUri($category->id));
        $updatedCategory = Category::query()->first();
        $this->assertEquals($data['title'], $updatedCategory->title);
        $this->assertEquals($data['code'], $updatedCategory->code);
        $this->assertEquals($category->id, $updatedCategory->id);
    }

    public function test_a_category_cannot_be_updated_by_guest(): void
    {
        $category = Category::factory()->create();
        $data = [
            'title' => 'Test category',
            'code'  => 'invalid',
        ];
        $response = $this->patch($this->getUri($category->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_category_cannot_be_updated_by_user(): void
    {
        $category = Category::factory()->create();
        $data = [
            'title' => 'Test category',
            'code'  => 'invalid',
        ];
        $response = $this->actingAsUser()->patch($this->getUri($category->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_category_with_full_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        Category::query()->create([
            'title' => 'Parent category',
            'code'  => 'parent_category',
        ]);
        Category::query()->create([
            'title' => 'Parent category 2',
            'code'  => 'parent_category_2',
        ]);
        $category = Category::factory()->create([
            'parent_id' => 1,
        ]);
        $baseService = new BaseService();
        $previewImage = File::create('test_preview_image.jpg');
        $backgroundImage = File::create('test_background_image.jpg');
        $data = [
            'title'            => 'Test category',
            'code'             => 'invalid',
            'preview_image'    => $previewImage,
            'background_image' => $backgroundImage,
            'active'           => 1,
            'sort'             => 0,
            'parent_id'        => 2,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUri($category->id), $data);
        $response->assertRedirect($this->getShowUri($category->id));
        $updatedCategory = Category::query()->find(3);
        $this->assertEquals($data['title'], $updatedCategory->title);
        $this->assertEquals($data['code'], $updatedCategory->code);
        $this->assertEquals($baseService->getImageFromStorage($previewImage), $updatedCategory->preview_image);
        Storage::disk($baseService->getStorageDisk())->assertExists($updatedCategory->preview_image);
        $this->assertEquals($baseService->getImageFromStorage($backgroundImage), $updatedCategory->background_image);
        Storage::disk($baseService->getStorageDisk())->assertExists($updatedCategory->background_image);
        $this->assertEquals($data['active'], $updatedCategory->active);
        $this->assertEquals($data['sort'], $updatedCategory->sort);
        $this->assertEquals($data['parent_id'], $updatedCategory->parent_id);
        $this->assertEquals($category->id, $updatedCategory->id);
    }

    public function test_a_category_with_empty_data_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUri($category->id));
        $response->assertRedirectBackWithErrors(['title', 'code']);
        $response->assertInvalid('title');
        $response->assertInvalid('code');
    }

    public function test_a_category_with_empty_title_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'title' => '',
            'code'  => 'invalid',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUri($category->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_category_with_invalid_type_of_title_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'title' => 123,
            'code'  => 'invalid',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUri($category->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_category_with_empty_code_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'title' => 'Test category',
            'code'  => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUri($category->id), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
    }

    public function test_a_category_with_invalid_type_of_code_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'title' => $category->title,
            'code'  => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUri($category->id), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
    }

    public function test_a_category_with_invalid_value_of_code_cannot_be_updated(): void
    {
        Category::query()->create([
            'title' => 'Test category',
            'code'  => 'invalid',
        ]);
        $category = Category::factory()->create();
        $data = [
            'title' => $category->title,
            'code'  => 'invalid',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUri($category->id), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
    }

    public function test_a_category_with_invalid_type_of_preview_image_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'title'         => $category->title,
            'code'          => $category->code,
            'preview_image' => 'test_preview_image',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUri($category->id), $data);
        $response->assertRedirectBackWithErrors('preview_image');
        $response->assertInvalid('preview_image');
    }

    public function test_a_category_with_invalid_type_of_background_image_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'title'            => $category->title,
            'code'             => $category->code,
            'background_image' => 'test_background_image',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUri($category->id), $data);
        $response->assertRedirectBackWithErrors('background_image');
        $response->assertInvalid('background_image');
    }

    public function test_a_category_with_invalid_type_of_parent_id_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'title'     => $category->title,
            'code'      => $category->code,
            'parent_id' => 'test',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUri($category->id), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
    }

    public function test_a_category_with_invalid_value_of_parent_id_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'title'     => $category->title,
            'code'      => $category->code,
            'parent_id' => 10,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUri($category->id), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
    }

    public function test_a_category_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test category',
            'code'  => 'invalid',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_category_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test category',
            'code'  => 'invalid',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUri(10), $data);
        $response->assertNotFound();
    }
}
