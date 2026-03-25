<?php

namespace Tests\Feature\API\Category;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Eloquent\Collection;
use Tests\Feature\API\TestCase as ApiTestCase;

class TestCase extends ApiTestCase
{
    protected const INDEX_URI = '/api/categories';
    protected const SHOW_URI_TEMPLATE = '/api/categories/{code}';
    protected const INDEX_CACHE_KEY = 'category:index';
    protected const SHOW_CACHE_KEY_TEMPLATE = 'category:show_by_code:{code}';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }

    protected function getShowUri(string $code): string
    {
        return str_replace('{code}', $code, self::SHOW_URI_TEMPLATE);
    }

    protected function getIndexCacheKey(): string
    {
        return self::INDEX_CACHE_KEY;
    }

    protected function getShowCacheKey(string $code): string
    {
        return str_replace('{code}', $code, self::SHOW_CACHE_KEY_TEMPLATE);
    }

    protected function makeJsonTreeCategories(Collection $categories): array
    {
        return $categories->map(fn (Category $category) => $this->makeJsonTreeCategory($category))->toArray();
    }

    protected function makeJsonTreeCategory(?Category $category): ?array
    {
        return $category ? array_merge(
            $this->makeJsonCategory($category),
            [
                'parent'   => $this->makeJsonCategory($category->getParent()),
                'children' => $this->makeJsonChildrenCategories($category->getActiveChildren()),
            ]
        ) : null;
    }

    protected function makeJsonChildrenCategories(Collection $categories): array
    {
        return $categories->map(fn (Category $category) => array_merge(
            $this->makeJsonCategory($category),
            [
                'children' => $this->makeJsonChildrenCategories($category->getActiveChildren()),
            ]
        ))->toArray();
    }
}
