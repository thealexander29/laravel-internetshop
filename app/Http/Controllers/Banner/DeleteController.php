<?php

namespace App\Http\Controllers\Banner;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Services\Banner\BannerService;
use Illuminate\Http\RedirectResponse;

class DeleteController extends Controller
{
    public function __invoke(Banner $banner): RedirectResponse
    {
        $bannerService = new BannerService($banner);
        $bannerService->deleteBanner();
        return redirect()->route('banner.index');
    }
}
