<?php

namespace Tests\Feature\Color;

use App\Models\Color;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_color_can_be_stored_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'title'     => 'Test color',
            'rgb_value' => 'fff',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
        $color = Color::query()->first();
        $this->assertEquals($data['title'], $color->title);
        $this->assertEquals($data['rgb_value'], $color->rgb_value);
    }

    public function test_a_color_cannot_be_stored_by_guest(): void
    {
        $data = [
            'title'     => 'Test color',
            'rgb_value' => 'fff',
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_color_cannot_be_stored_by_user(): void
    {
        $data = [
            'title'     => 'Test color',
            'rgb_value' => 'fff',
        ];
        $response = $this->actingAsUser()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getAdminLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_color_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsAdmin()->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors(['title', 'rgb_value']);
        $response->assertInvalid('title');
        $response->assertInvalid('rgb_value');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_color_with_empty_title_cannot_be_stored(): void
    {
        $data = [
            'title'     => '',
            'rgb_value' => 'fff',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_color_with_invalid_type_of_title_cannot_be_stored(): void
    {
        $data = [
            'title'     => 123,
            'rgb_value' => 'fff',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_color_with_empty_rgb_value_cannot_be_stored(): void
    {
        $data = [
            'title' => 'Test color',
            'rgb_value'  => '',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('rgb_value');
        $response->assertInvalid('rgb_value');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_color_with_invalid_type_of_rgb_value_cannot_be_stored(): void
    {
        $data = [
            'title' => 'Test color',
            'rgb_value'  => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('rgb_value');
        $response->assertInvalid('rgb_value');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_color_with_invalid_value_of_rgb_value_cannot_be_stored(): void
    {
        $data = [
            'title'     => 'Test color 2',
            'rgb_value' => 'test_rgb_value',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('rgb_value');
        $response->assertInvalid('rgb_value');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_color_index_can_be_refreshed_after_store(): void
    {
        $this->withoutExceptionHandling();
        Color::factory(3)->create();
        $indexCacheKey = $this->getIndexCacheKey();
        $this->assertFalse(Cache::has($indexCacheKey));
        $responseApi = $this->postJson($this->getApiProductFilterListUri());
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($indexCacheKey));
        $data = [
            'title'     => 'Test color',
            'rgb_value' => 'fff',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getIndexUri());
        $this->assertFalse(Cache::has($indexCacheKey));
    }
}
