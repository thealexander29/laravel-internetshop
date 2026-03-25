<?php

namespace Tests\Feature\API\Page;

use App\Models\Page;
use App\Services\Page\PageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Mockery\MockInterface;

class ShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_page_show_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Page::factory()->create();
        $page = Page::query()->find(1);
        $jsonPage = [
            'id'                   => $page->id,
            'title'                => $page->title,
            'code'                 => $page->code,
            'background_image_url' => $page->backgroundImageUrl,
            'parent'               => null,
            'content'              => $page->content,
        ];
        $response = $this->getJson($this->getShowUri($page->code));
        $response->assertOk();
        $response->assertExactJson([
            'data' => $jsonPage,
        ]);
    }

    public function test_a_page_show_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Page::factory()->create();
        Page::factory()->create(['parent_id' => 1]);
        Page::factory()->create(['parent_id' => 2]);
        $page = Page::query()->find(3);
        $response = $this->getJson($this->getShowUri($page->code));
        $response->assertOk();
        $response->assertExactJson([
            'data' => $this->makeJsonPage($page),
        ]);
    }

    public function test_a_page_show_with_invalid_value_of_code_cannot_be_viewed(): void
    {
        Page::factory()->create(['code' => 'test_code']);
        $response = $this->getJson($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_page_show_can_be_cached(): void
    {
        $this->withoutExceptionHandling();
        Page::factory()->create();
        Page::factory()->create(['parent_id' => 1]);
        $page = Page::query()->find(2);
        $this->partialMock(PageService::class, function (MockInterface $mock) use ($page) {
            $mock->shouldAllowMockingProtectedMethods();
            $mock->shouldReceive('loadPageByCode')->once()->andReturn($page);
        });
        $cacheKey = $this->getShowCacheKey($page->code);
        $this->assertEmpty(Cache::get($cacheKey));
        $response = $this->getJson($this->getShowUri($page->code));
        $response->assertOk();
        $this->assertEquals($page, Cache::get($cacheKey));
        $response2 = $this->getJson($this->getShowUri($page->code));
        $response2->assertOk();
        $this->travel(1)->day();
        $this->assertEmpty(Cache::get($cacheKey));
    }
}
