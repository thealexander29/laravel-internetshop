<?php

namespace Tests\Feature\Page;

use App\Models\Page;
use App\Services\BaseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_page_can_be_stored_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'title' => 'Test page',
            'code'  => 'test_page',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $page = Page::query()->first();
        $this->assertEquals($data['title'], $page->title);
        $this->assertEquals($data['code'], $page->code);
    }

    public function test_a_page_cannot_be_stored_by_guest(): void
    {
        $data = [
            'title' => 'Test page',
            'code'  => 'test_page',
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_page_cannot_be_stored_by_user(): void
    {
        $data = [
            'title' => 'Test page',
            'code'  => 'test_page',
        ];
        $response = $this->actingAsUser()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_page_with_full_data_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        Page::query()->create([
            'title' => 'Parent page',
            'code'  => 'parent_page',
        ]);
        $baseService = new BaseService();
        $backgroundImage = File::create('test_background_image.jpg');
        $data = [
            'title'            => 'Test page',
            'code'             => 'test_page',
            'background_image' => $backgroundImage,
            'parent_id'        => 1,
            'content'          => 'Test content',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 2);
        $page = Page::query()->find(2);
        $this->assertEquals($data['title'], $page->title);
        $this->assertEquals($data['code'], $page->code);
        $this->assertEquals($baseService->getImageFromStorage($backgroundImage), $page->background_image);
        Storage::disk($baseService->getStorageDisk())->assertExists($page->background_image);
        $this->assertEquals($data['parent_id'], $page->parent_id);
        $this->assertEquals($data['content'], $page->content);
    }

    public function test_a_page_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsAdmin()->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors(['title', 'code']);
        $response->assertInvalid('title');
        $response->assertInvalid('code');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_page_with_empty_title_cannot_be_stored(): void
    {
        $data = [
            'title' => '',
            'code'  => 'test_page',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_page_with_invalid_type_of_title_cannot_be_stored(): void
    {
        $data = [
            'title' => 123,
            'code'  => 'test_page',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_page_with_empty_code_cannot_be_stored(): void
    {
        $data = [
            'title' => 'Test page',
            'code'  => '',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_page_with_invalid_type_of_code_cannot_be_stored(): void
    {
        $data = [
            'title' => 'Test page',
            'code'  => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('code');
        $response->assertInvalid('code');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_page_with_invalid_type_of_background_image_cannot_be_stored(): void
    {
        $data = [
            'title'            => 'Test page',
            'code'             => 'test_page',
            'background_image' => 'test_background_image',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('background_image');
        $response->assertInvalid('background_image');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_page_with_invalid_type_of_parent_id_cannot_be_stored(): void
    {
        $data = [
            'title'     => 'Test page',
            'code'      => 'test_page',
            'parent_id' => 'test_parent_id',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_page_with_invalid_value_of_parent_id_cannot_be_stored(): void
    {
        $data = [
            'title'     => 'Test page',
            'code'      => 'test_page',
            'parent_id' => 10,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_page_with_invalid_type_of_content_cannot_be_stored(): void
    {
        $data = [
            'title'   => 'Test page',
            'code'    => 'test_page',
            'content' => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('content');
        $response->assertInvalid('content');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_page_relation_to_the_children_can_be_refreshed_after_store(): void
    {
        $this->withoutExceptionHandling();
        $parent = Page::factory()->create(['parent_id' => null]);
        $anotherParent = Page::factory()->create(['parent_id' => null]);
        Page::factory()->create(['parent_id' => $parent->id]);
        Page::factory()->create(['parent_id' => $anotherParent->id]);
        $parent->getActiveChildren();
        $anotherParent->getActiveChildren();
        $childrenCacheKey = $this->getChildrenCacheKey($parent->id);
        $anotherChildrenCacheKey = $this->getChildrenCacheKey($anotherParent->id);
        $this->assertTrue(Cache::has($childrenCacheKey));
        $this->assertTrue(Cache::has($anotherChildrenCacheKey));
        $data = [
            'title'     => 'Test page',
            'code'      => 'test_page',
            'parent_id' => $parent->id,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($childrenCacheKey));
        $this->assertTrue(Cache::has($anotherChildrenCacheKey));
    }
}
