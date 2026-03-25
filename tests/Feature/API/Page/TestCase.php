<?php

namespace Tests\Feature\API\Page;

use App\Models\Page;
use Tests\Feature\API\TestCase as ApiTestCase;

class TestCase extends ApiTestCase
{
    protected const INDEX_URI = '/api/pages';
    protected const SHOW_URI_TEMPLATE = '/api/pages/{code}';
    protected const SHOW_CACHE_KEY_TEMPLATE = 'page:show_by_code:{code}';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }

    protected function getShowUri(string $code): string
    {
        return str_replace('{code}', $code, self::SHOW_URI_TEMPLATE);
    }

    protected function getShowCacheKey(string $code): string
    {
        return str_replace('{code}', $code, self::SHOW_CACHE_KEY_TEMPLATE);
    }

    protected function makeJsonPage(?Page $page): ?array
    {
        return $page ? [
            'id'                   => $page->id,
            'title'                => $page->title,
            'code'                 => $page->code,
            'background_image_url' => $page->backgroundImageUrl,
            'parent'               => $this->makeJsonPage($page->getParent()),
            'content'              => $page->content,
        ] : null;
    }
}
