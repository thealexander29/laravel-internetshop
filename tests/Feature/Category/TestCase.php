<?php

namespace Tests\Feature\Category;

use App\Services\BaseService;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase as BaseTestCase;

class TestCase extends BaseTestCase
{
    protected const DATABASE = 'categories';
    protected const INDEX_URI = '/admin/categories';
    protected const SHOW_URI_TEMPLATE = '/admin/categories/{id}';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }

    protected function getShowUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::SHOW_URI_TEMPLATE);
    }

    protected function setUp(): void
    {
        parent::setUp();
        $baseService = new BaseService();
        Storage::fake($baseService->getStorageDisk());
    }
}
