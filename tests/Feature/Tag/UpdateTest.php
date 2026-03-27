<?php

namespace Tests\Feature\Tag;

use App\Models\Product;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class UpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_tag_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $tag = Tag::factory()->create();
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($tag->id), $data);
        $response->assertRedirect($this->getShowUri($tag->id));
        $updatedTag = Tag::query()->find($tag->id);
        $this->assertEquals($tag->id, $updatedTag->id);
        $this->assertEquals($data['title'], $updatedTag->title);
    }

    public function test_a_tag_cannot_be_updated_by_guest(): void
    {
        $tag = Tag::factory()->create();
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->patch($this->getUpdateUri($tag->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_tag_cannot_be_updated_by_user(): void
    {
        $tag = Tag::factory()->create();
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($tag->id), $data);
        $response->assertRedirect($this->getAdminLoginUri());
    }

    public function test_a_tag_with_empty_data_cannot_be_updated(): void
    {
        $tag = Tag::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($tag->id));
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_tag_with_empty_title_cannot_be_updated(): void
    {
        $tag = Tag::factory()->create();
        $data = [
            'title' => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($tag->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_tag_with_with_invalid_type_of_title_cannot_be_updated(): void
    {
        $tag = Tag::factory()->create();
        $data = [
            'title' => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($tag->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_tag_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_tag_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }

    public function test_a_tag_index_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        Tag::factory(3)->create();
        $indexCacheKey = $this->getIndexCacheKey();
        $this->assertFalse(Cache::has($indexCacheKey));
        $responseApi = $this->postJson($this->getApiProductFilterListUri());
        $responseApi->assertOk();
        $this->assertTrue(Cache::has($indexCacheKey));
        $tag = Tag::find(2);
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($tag->id), $data);
        $response->assertRedirect($this->getShowUri($tag->id));
        $this->assertFalse(Cache::has($indexCacheKey));
    }

    public function test_a_tag_relation_to_the_product_can_be_refreshed_after_update(): void
    {
        $this->withoutExceptionHandling();
        Product::factory(2)->create();
        $tag = Tag::factory()->create();
        $anotherTag = Tag::factory()->create();
        $product = Product::factory()->create();
        $product->tags()->attach([$tag->id]);
        $anotherProduct = Product::factory()->create();
        $anotherProduct->tags()->attach([$anotherTag->id]);
        $product->getTags();
        $anotherProduct->getTags();
        $productTagsCacheKey = $this->getProductTagsCacheKey($product->id);
        $anotherProductTagsCacheKey = $this->getProductTagsCacheKey($anotherProduct->id);
        $this->assertTrue(Cache::has($productTagsCacheKey));
        $this->assertTrue(Cache::has($anotherProductTagsCacheKey));
        $data = [
            'title' => 'Test tag',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($tag->id), $data);
        $response->assertRedirect($this->getShowUri($tag->id));
        $this->assertFalse(Cache::has($productTagsCacheKey));
        $this->assertTrue(Cache::has($anotherProductTagsCacheKey));
    }
}
