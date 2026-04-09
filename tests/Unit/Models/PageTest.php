<?php

namespace Tests\Unit\Models;

use App\Http\Filters\PageFilter;
use App\Models\Page;
use App\Services\Page\PageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_page_is_model(): void
    {
        $page = Page::factory()->create();
        $this->assertInstanceOf(Page::class, $page);
    }

    public function test_a_page_can_get_service(): void
    {
        $page = Page::factory()->create();
        $pageService = $page->getService();
        $this->assertInstanceOf(PageService::class, $pageService);
    }

    public function test_a_page_can_get_empty_service(): void
    {
        $page = Page::factory()->create();
        $pageService = $page->getEmptyService();
        $this->assertInstanceOf(PageService::class, $pageService);
    }

    public function test_a_model_page_can_get_filter(): void
    {
        $pageFilter = Page::getFilter([
            'page'     => 1,
            'per_page' => 10,
            'sort'     => 'id',
            'order'    => 'desc',
        ]);
        $this->assertInstanceOf(PageFilter::class, $pageFilter);
    }

    public function test_a_page_can_get_background_image_url_attribute(): void
    {
        $page = Page::factory()->create();
        $this->assertEquals(url("storage/{$page->background_image}"), $page->backgroundImageUrl);
    }
}
