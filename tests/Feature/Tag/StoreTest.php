<?php

namespace Tests\Feature\Tag;

use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_tag_can_be_stored_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $tag = Tag::query()->first();
        $this->assertEquals($data['title'], $tag->title);
    }

    public function test_a_tag_cannot_be_stored_by_guest(): void
    {
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_tag_cannot_be_stored_by_user(): void
    {
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->actingAsUser()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_tag_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsAdmin()->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_tag_with_empty_title_cannot_be_stored(): void
    {
        $data = [
            'title' => '',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_tag_with_invalid_type_of_title_cannot_be_stored(): void
    {
        $data = [
            'title' => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_tag_index_can_be_refreshed_after_store(): void
    {
        $this->withoutExceptionHandling();
        Tag::factory(3)->create();
        $indexCacheKey = $this->getIndexCacheKey();
        $this->assertFalse(Cache::has($indexCacheKey));
        $responseApi = $this->postJson($this->getApiProductFilterListUri());
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($indexCacheKey));
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($indexCacheKey));
    }
}
