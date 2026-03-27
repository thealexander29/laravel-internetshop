<?php

namespace Tests\Feature\Color;

use App\Models\Color;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_color_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $color = Color::factory()->create();
        $data = [
            'title'     => 'Test color',
            'rgb_value' => 'fff',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($color->id), $data);
        $response->assertRedirect($this->getShowUri($color->id));
        $updatedColor = Color::query()->find($color->id);
        $this->assertEquals($color->id, $updatedColor->id);
        $this->assertEquals($data['title'], $updatedColor->title);
        $this->assertEquals($data['rgb_value'], $updatedColor->rgb_value);
    }

    public function test_a_color_cannot_be_updated_by_guest(): void
    {
        $color = Color::factory()->create();
        $data = [
            'title'     => 'Test color',
            'rgb_value' => 'fff',
        ];
        $response = $this->patch($this->getUpdateUri($color->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_color_cannot_be_updated_by_user(): void
    {
        $color = Color::factory()->create();
        $data = [
            'title'     => 'Test color',
            'rgb_value' => 'fff',
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($color->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_color_with_empty_data_cannot_be_updated(): void
    {
        $color = Color::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($color->id));
        $response->assertRedirectBackWithErrors(['title', 'rgb_value']);
        $response->assertInvalid('title');
        $response->assertInvalid('rgb_value');
    }

    public function test_a_color_with_empty_title_cannot_be_updated(): void
    {
        $color = Color::factory()->create();
        $data = [
            'title'     => '',
            'rgb_value' => $color->rgb_value,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($color->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_color_with_invalid_type_of_title_cannot_be_updated(): void
    {
        $color = Color::factory()->create();
        $data = [
            'title'     => 123,
            'rgb_value' => $color->rgb_value,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($color->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_color_with_empty_rgb_value_cannot_be_updated(): void
    {
        $color = Color::factory()->create();
        $data = [
            'title'     => $color->title,
            'rgb_value' => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($color->id), $data);
        $response->assertRedirectBackWithErrors('rgb_value');
        $response->assertInvalid('rgb_value');
    }

    public function test_a_color_with_invalid_type_of_rgb_value_cannot_be_updated(): void
    {
        $color = Color::factory()->create();
        $data = [
            'title'     => $color->title,
            'rgb_value' => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($color->id), $data);
        $response->assertRedirectBackWithErrors('rgb_value');
        $response->assertInvalid('rgb_value');
    }

    public function test_a_color_with_invalid_value_of_rgb_value_cannot_be_updated(): void
    {
        $color = Color::factory()->create();
        $data = [
            'title'     => $color->title,
            'rgb_value' => 'test_rgb_value',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($color->id), $data);
        $response->assertRedirectBackWithErrors('rgb_value');
        $response->assertInvalid('rgb_value');
    }

    public function test_a_color_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'title'     => 'Test color',
            'rgb_value' => 'fff',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_color_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'title'     => 'Test color',
            'rgb_value' => 'fff',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }

    public function test_a_color_index_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        Color::factory(3)->create();
        $indexCacheKey = $this->getIndexCacheKey();
        $this->assertFalse(Cache::has($indexCacheKey));
        $responseApi = $this->postJson($this->getApiProductFilterListUri());
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($indexCacheKey));
        $color = Color::find(2);
        $data = [
            'title'     => 'Test color',
            'rgb_value' => 'fff',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($color->id), $data);
        $response->assertRedirect($this->getShowUri($color->id));
        $this->assertFalse(Cache::has($indexCacheKey));
    }

    public function test_a_color_relation_to_the_product_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(2)->create();
        $color = Color::factory()->create();
        $anotherColor = Color::factory()->create();
        $product = Product::factory()->create();
        $product->colors()->attach([$color->id]);
        $anotherProduct = Product::factory()->create();
        $anotherProduct->colors()->attach([$anotherColor->id]);
        $product->getColors();
        $anotherProduct->getColors();
        $productColorsCacheKey = $this->getProductColorsCacheKey($product->id);
        $anotherProductColorsCacheKey = $this->getProductColorsCacheKey($anotherProduct->id);
        $this->assertTrue(Cache::has($productColorsCacheKey));
        $this->assertTrue(Cache::has($anotherProductColorsCacheKey));
        $data = [
            'title'     => 'Test color',
            'rgb_value' => 'fff',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($color->id), $data);
        $response->assertRedirect($this->getShowUri($color->id));
        $this->assertFalse(Cache::has($productColorsCacheKey));
        $this->assertTrue(Cache::has($anotherProductColorsCacheKey));
    }
}
