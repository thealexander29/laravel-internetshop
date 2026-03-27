<?php

namespace Tests\Feature\API\Banner;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Services\Banner\BannerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Mockery\MockInterface;

class IndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_banner_index_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Banner::factory(10)->create(['active' => true]);
        $banners = Banner::query()->orderBy('sort')->where('active', true)->get();
        $jsonBanners = $banners->map(fn ($banner) => [
            'id'          => $banner->id,
            'title'       => $banner->title,
            'image_url'   => $banner->imageUrl,
            'content'     => $banner->content,
            'button_text' => $banner->button_text,
            'button_url'  => $banner->button_url,
            'product'     => null,
            'category'    => null,
            'type'        => $banner->type,
            'active'      => $banner->active,
        ])->toArray();
        $data = [
            'types' => $banners->unique('type')->pluck('type')->toArray(),
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $jsonBanners,
        ]);
    }

    public function test_a_banner_index_with_empty_banners_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'types' => ['test_type'],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => [],
        ]);
    }

    public function test_a_banner_index_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(3)->create();
        Product::factory(3)->create();
        Banner::factory(10)->create(['active' => true]);
        $banners = Banner::query()->orderBy('sort')->where('active', true)->get();
        $data = [
            'types' => $banners->unique('type')->pluck('type')->toArray(),
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonBanners($banners),
        ]);
    }

    public function test_a_banner_index_with_empty_data_cannot_be_viewed(): void
    {
        $response = $this->postJson($this->getIndexUri());
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'types',
        ]);
    }

    public function test_a_banner_index_with_types_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $banner1 = Banner::factory()->create(['title' => 'Test banner', 'type' => 'tile', 'active' => true]);
        $banner2 = Banner::factory()->create(['title' => 'Test banner 2', 'type' => 'section', 'active' => true]);
        $anotherBanner = Banner::factory()->create(['title' => 'Test another banner', 'type' => 'main', 'active' => true]);
        $this->assertNotEquals($banner1->type, $anotherBanner->type);
        $this->assertNotEquals($banner2->type, $anotherBanner->type);
        $data = [
            'types' => [$banner1->type, $banner2->type],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['title' => $banner1->title]);
        $response->assertJsonFragment(['title' => $banner2->title]);
        $response->assertJsonMissing(['title' => $anotherBanner->title]);
    }

    public function test_a_banner_index_with_empty_types_cannot_be_viewed(): void
    {
        $data = [
            'types' => '',
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('types');
    }

    public function test_a_banner_index_with_invalid_type_of_types_cannot_be_viewed(): void
    {
        $data = [
            'types' => 'test_types',
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('types');
    }

    public function test_a_banner_index_with_sort_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $banner = Banner::factory()->create(['title' => 'Test banner', 'sort' => 20, 'active' => true]);
        $banner2 = Banner::factory()->create(['title' => 'Test banner 2', 'sort' => 30, 'active' => true]);
        $banner3 = Banner::factory()->create(['title' => 'Test banner 3', 'sort' => 10, 'active' => true]);
        $data = [
            'types' => [$banner->type, $banner2->type, $banner3->type],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJson([
            'data' => [
                ['title' => $banner3->title],
                ['title' => $banner->title],
                ['title' => $banner2->title],
            ],
        ]);
    }

    public function test_a_banner_index_with_active_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $banner = Banner::factory()->create(['title' => 'Test banner', 'active' => true]);
        $banner2 = Banner::factory()->create(['title' => 'Test banner 2', 'active' => true]);
        $anotherBanner = Banner::factory()->create(['title' => 'Test another banner', 'active' => false]);
        $data = [
            'types' => [$banner->type, $banner2->type, $anotherBanner->type],
        ];
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $response->assertJsonFragment(['title' => $banner->title]);
        $response->assertJsonFragment(['title' => $banner2->title]);
        $response->assertJsonMissing(['title' => $anotherBanner->title]);
    }

    public function test_a_banner_index_can_be_cached(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(2)->create(['active' => true]);
        Product::factory(2)->create(['active' => true]);
        Banner::factory(5)->create(['active' => true]);
        $banners = Banner::query()->orderBy('sort')->where('active', true)->get();
        $data = [
            'types' => $banners->unique('type')->pluck('type')->toArray(),
        ];
        $this->partialMock(BannerService::class, function (MockInterface $mock) use ($banners) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('loadBanners')->once()->andReturn($banners);
        });
        $keysCacheKey = $this->getKeysCacheKey();
        $indexCacheKey = $this->getIndexCacheKey($data);
        $this->assertEmpty(Cache::get($keysCacheKey));
        $this->assertEmpty(Cache::get($indexCacheKey));
        $response = $this->postJson($this->getIndexUri(), $data);
        $response->assertOk();
        $this->assertNotEmpty(Cache::get($keysCacheKey));
        $this->assertEquals($banners, Cache::get($indexCacheKey));
        $response2 = $this->postJson($this->getIndexUri(), $data);
        $response2->assertOk();
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($keysCacheKey));
        $this->assertEmpty(Cache::get($indexCacheKey));
    }
}
