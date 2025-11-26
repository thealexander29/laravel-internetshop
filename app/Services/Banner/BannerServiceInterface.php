<?php

namespace App\Services\Banner;

use App\Models\Banner;

interface BannerServiceInterface
{
    public function storeBanner(): Banner|false;

    public function updateBanner(): Banner;

    public function deleteBanner(): bool;
}
