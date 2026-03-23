<?php

namespace App\Services\Banner;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

interface BannerServiceInterface
{
    public function storeBanner(): Banner|false;

    public function updateBanner(): bool;

    public function deleteBanner(): bool;

    public function getBanners(array $data): Collection;

    public function getProduct(Banner $banner): ?Product;

    public function getCategory(Banner $banner): ?Category;
}
