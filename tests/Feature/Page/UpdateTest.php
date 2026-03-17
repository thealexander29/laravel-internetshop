<?php

namespace Tests\Feature\Page;

use App\Models\Page;
use App\Services\BaseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File;
use Illuminate\Support\Facades\Storage;

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_page_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $page = Page::factory()->create();
        $data = [
            'title' => 'Test page',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($page->id), $data);
        $response->assertRedirect($this->getShowUri($page->id));
        $updatedPage = Page::query()->find($page->id);
        $this->assertEquals($page->id, $updatedPage->id);
        $this->assertEquals($data['title'], $updatedPage->title);
        $this->assertEquals($data['code'], $updatedPage->code);
    }

    public function test_a_page_cannot_be_updated_by_guest(): void
    {
        $page = Page::factory()->create();
        $data = [
            'title' => 'Test page',
            'code'  => 'test_code',
        ];
        $response = $this->patch($this->getUpdateUri($page->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_page_cannot_be_updated_by_user(): void
    {
        $page = Page::factory()->create();
        $data = [
            'title' => 'Test page',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($page->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_page_with_full_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        Page::factory(2)->create();
        $page = Page::factory()->create();
        $baseService = new BaseService();
        $backgroundImage = File::create('test_background_image.jpg');
        $data = [
            'title'            => 'Test page',
            'code'             => 'test_code',
            'background_image' => $backgroundImage,
            'parent_id'        => 2,
            'content'          => 'Test content',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($page->id), $data);
        $response->assertRedirect($this->getShowUri($page->id));
        $updatedPage = Page::query()->find($page->id);
        $this->assertEquals($page->id, $updatedPage->id);
        $this->assertEquals($data['title'], $updatedPage->title);
        $this->assertEquals($data['code'], $updatedPage->code);
        $this->assertEquals($baseService->getImageFromStorage($backgroundImage), $updatedPage->background_image);
        Storage::disk($baseService->getStorageDisk())->assertExists($updatedPage->background_image);
        $this->assertEquals($data['parent_id'], $updatedPage->parent_id);
        $this->assertEquals($data['content'], $updatedPage->content);
    }

    public function test_a_page_with_clear_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        Page::factory()->create();
        $page = Page::factory()->create([
            'title'            => 'Test page',
            'code'             => 'test_code',
            'background_image' => 'test_background_image.jpg',
            'parent_id'        => 1,
            'content'          => 'Test content',
        ]);
        $this->assertNotEmpty($page->background_image);
        $this->assertNotEmpty($page->parent_id);
        $this->assertNotEmpty($page->content);
        $data = [
            'title'                  => $page->title,
            'code'                   => $page->code,
            'background_image_clear' => true,
            'parent_id'              => null,
            'content'                => null,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($page->id), $data);
        $response->assertRedirect($this->getShowUri($page->id));
        $updatedPage = Page::query()->find($page->id);
        $this->assertEquals($page->id, $updatedPage->id);
        $this->assertEmpty($updatedPage->background_image);
        $this->assertEmpty($updatedPage->parent_id);
        $this->assertEmpty($updatedPage->content);
    }

    public function test_a_page_with_empty_data_cannot_be_updated(): void
    {
        $page = Page::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($page->id));
        $response->assertRedirectBackWithErrors(['title', 'code']);
        $response->assertInvalid('title');
        $response->assertInvalid('code');
    }

    public function test_a_page_with_empty_title_cannot_be_updated(): void
    {
        $page = Page::factory()->create();
        $data = [
            'title' => '',
            'code'  => $page->code,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($page->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_page_with_invalid_type_of_title_cannot_be_updated(): void
    {
        $page = Page::factory()->create();
        $data = [
            'title' => 123,
            'code'  => $page->code,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($page->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_page_with_empty_code_cannot_be_updated(): void
    {
        $page = Page::factory()->create();
        $data = [
            'title' => $page->title,
            'code'  => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($page->id), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
    }

    public function test_a_page_with_invalid_type_of_code_cannot_be_updated(): void
    {
        $page = Page::factory()->create();
        $data = [
            'title' => $page->title,
            'code'  => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($page->id), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
    }

    public function test_a_page_with_invalid_type_of_background_image_cannot_be_updated(): void
    {
        $page = Page::factory()->create();
        $data = [
            'title'            => $page->title,
            'code'             => $page->code,
            'background_image' => 'test_background_image',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($page->id), $data);
        $response->assertRedirectBackWithErrors('background_image');
        $response->assertInvalid('background_image');
    }

    public function test_a_page_with_invalid_type_of_parent_id_cannot_be_updated(): void
    {
        $page = Page::factory()->create();
        $data = [
            'title'     => $page->title,
            'code'      => $page->code,
            'parent_id' => 'test_parent_id',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($page->id), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
    }

    public function test_a_page_with_invalid_value_of_parent_id_cannot_be_updated(): void
    {
        $page = Page::factory()->create();
        $data = [
            'title'     => $page->title,
            'code'      => $page->code,
            'parent_id' => 10,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($page->id), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
    }

    public function test_a_page_with_invalid_type_of_content_cannot_be_updated(): void
    {
        $page = Page::factory()->create();
        $data = [
            'title'   => $page->title,
            'code'    => $page->code,
            'content' => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($page->id), $data);
        $response->assertRedirectBackWithErrors('content');
        $response->assertInvalid('content');
    }

    public function test_a_page_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test page',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_page_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test page',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }
}
