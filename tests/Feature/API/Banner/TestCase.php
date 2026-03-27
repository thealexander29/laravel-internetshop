<?php

namespace Tests\Feature\API\Banner;

use App\Models\Banner;
use Illuminate\Database\Eloquent\Collection;
use Tests\Feature\API\TestCase as ApiTestCase;

class TestCase extends ApiTestCase
{
    protected const INDEX_URI = '/api/banners';
    protected const KEYS_CACHE_KEY = 'banner:keys';
    protected const INDEX_CACHE_KEY_TEMPLATE = 'banner:index:{data}';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }

    protected function getKeysCacheKey(): string
    {
        return self::KEYS_CACHE_KEY;
    }

    protected function getIndexCacheKey(array $data): string
    {
        return str_replace('{data}', md5(json_encode($data)), self::INDEX_CACHE_KEY_TEMPLATE);
    }

    protected function makeJsonBanners(Collection $banners): array
    {
        return $banners->map(fn (Banner $banner) => $this->makeJsonBanner($banner))->toArray();
    }

    protected function makeJsonBanner(?Banner $banner): ?array
    {
        return $banner ? [
            'id'          => $banner->id,
            'title'       => $banner->title,
            'image_url'   => $banner->imageUrl,
            'content'     => $banner->content,
            'button_text' => $banner->button_text,
            'button_url'  => $banner->button_url,
            'product'     => $this->makeJsonShowProduct($banner->getProduct()),
            'category'    => $this->makeJsonCategory($banner->getCategory()),
            'type'        => $banner->type,
            'active'      => $banner->active,
        ] : null;
    }
}
