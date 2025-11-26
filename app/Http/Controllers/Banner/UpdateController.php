<?php

namespace App\Http\Controllers\Banner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Banner\UpdateRequest;
use App\Models\Banner;
use App\Services\Banner\BannerDataService;
use App\Services\Banner\BannerService;
use Illuminate\Http\RedirectResponse;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request, Banner $banner): RedirectResponse
    {
        $data = $request->validated();
        $bannerService = new BannerService($banner, new BannerDataService($data));
        $banner = $bannerService->updateBanner();
        return redirect()->route('banner.show', compact('banner'));
    }
}
