<?php

namespace App\Services\Banner;

use App\Models\Banner;
use Illuminate\Database\Eloquent\Collection;

interface BannerServiceInterface
{
    public function getProductCacheKey(int $id): string;

    public function getCategoryCacheKey(int $id): string;

    public function storeBanner(): Banner|false;

    public function updateBanner(): Banner;

    public function deleteBanner(): bool;

    public function getBanners(array $data): Collection;
}
