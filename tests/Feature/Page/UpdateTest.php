<?php

namespace Tests\Feature\Page;

use App\Models\Page;
use App\Services\BaseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File;
use Illuminate\Support\Facades\Cache;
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

    public function test_a_page_show_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        $page = Page::factory()->create();
        $showByCodeCacheKey = $this->getShowByCodeCacheKey($page->code);
        $this->assertFalse(Cache::has($showByCodeCacheKey));
        $responseApi = $this->getJson($this->getApiShowUri($page->code));
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($showByCodeCacheKey));
        $data = [
            'title' => 'Test page',
            'code'  => $page->code,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($page->id), $data);
        $response->assertRedirect($this->getShowUri($page->id));
        $this->assertFalse(Cache::has($showByCodeCacheKey));
    }

    public function test_a_page_show_can_be_refreshed_after_update_code(): void
    {
        $this->withoutExceptionHandling();
        $page = Page::factory()->create(['code' => 'test_page_before']);
        $showByCodeCacheKey = $this->getShowByCodeCacheKey($page->code);
        $this->assertFalse(Cache::has($showByCodeCacheKey));
        $responseApi = $this->getJson($this->getApiShowUri($page->code));
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($showByCodeCacheKey));
        $data = [
            'title' => 'Test page',
            'code'  => 'test_page_after',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($page->id), $data);
        $response->assertRedirect($this->getShowUri($page->id));
        $this->assertFalse(Cache::has($showByCodeCacheKey));
    }

    public function test_a_page_relation_to_the_parent_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        $page = Page::factory()->create(['parent_id' => null]);
        $anotherPage = Page::factory()->create(['parent_id' => null]);
        $child = Page::factory()->create(['parent_id' => $page->id]);
        $anotherChild = Page::factory()->create(['parent_id' => $anotherPage->id]);
        $child->getParent();
        $anotherChild->getParent();
        $parentCacheKey = $this->getParentCacheKey($child->id);
        $anotherParentCacheKey = $this->getParentCacheKey($anotherChild->id);
        $this->assertTrue(Cache::has($parentCacheKey));
        $this->assertTrue(Cache::has($anotherParentCacheKey));
        $data = [
            'title' => 'Test page',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($page->id), $data);
        $response->assertRedirect($this->getShowUri($page->id));
        $this->assertFalse(Cache::has($parentCacheKey));
        $this->assertTrue(Cache::has($anotherParentCacheKey));
    }

    public function test_a_page_relation_to_the_children_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        $parent = Page::factory()->create(['parent_id' => null]);
        $anotherParent = Page::factory()->create(['parent_id' => null]);
        Page::factory()->create(['parent_id' => $parent->id]);
        Page::factory()->create(['parent_id' => $anotherParent->id]);
        $page = Page::factory()->create([
            'parent_id' => $parent->id,
        ]);
        $parent->getActiveChildren();
        $anotherParent->getActiveChildren();
        $childrenCacheKey = $this->getChildrenCacheKey($parent->id);
        $anotherChildrenCacheKey = $this->getChildrenCacheKey($anotherParent->id);
        $this->assertTrue(Cache::has($childrenCacheKey));
        $this->assertTrue(Cache::has($anotherChildrenCacheKey));
        $data = [
            'title' => 'Test page',
            'code'  => 'test_code',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($page->id), $data);
        $response->assertRedirect($this->getShowUri($page->id));
        $this->assertFalse(Cache::has($childrenCacheKey));
        $this->assertTrue(Cache::has($anotherChildrenCacheKey));
    }

    public function test_a_page_relation_to_the_children_can_be_refreshed_after_update_relation(): void
    {
        $this->withoutExceptionHandling();
        $parentBefore = Page::factory()->create(['parent_id' => null]);
        $parentAfter = Page::factory()->create(['parent_id' => null]);
        $anotherParent = Page::factory()->create(['parent_id' => null]);
        Page::factory()->create(['parent_id' => $parentBefore->id]);
        Page::factory()->create(['parent_id' => $parentAfter->id]);
        Page::factory()->create(['parent_id' => $anotherParent->id]);
        $page = Page::factory()->create([
            'parent_id' => $parentBefore->id,
        ]);
        $parentBefore->getActiveChildren();
        $parentAfter->getActiveChildren();
        $anotherParent->getActiveChildren();
        $childrenBeforeCacheKey = $this->getChildrenCacheKey($parentBefore->id);
        $childrenAfterCacheKey = $this->getChildrenCacheKey($parentAfter->id);
        $anotherChildrenCacheKey = $this->getChildrenCacheKey($anotherParent->id);
        $this->assertTrue(Cache::has($childrenBeforeCacheKey));
        $this->assertTrue(Cache::has($childrenAfterCacheKey));
        $this->assertTrue(Cache::has($anotherChildrenCacheKey));
        $data = [
            'title'     => 'Test page',
            'code'      => 'test_code',
            'parent_id' => $parentAfter->id,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($page->id), $data);
        $response->assertRedirect($this->getShowUri($page->id));
        $this->assertFalse(Cache::has($childrenBeforeCacheKey));
        $this->assertFalse(Cache::has($childrenAfterCacheKey));
        $this->assertTrue(Cache::has($anotherChildrenCacheKey));
    }
}
