<?php

namespace App\Http\Controllers\Banner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Banner\StoreRequest;
use App\Services\Banner\BannerDataService;
use App\Services\Banner\BannerService;
use Illuminate\Http\RedirectResponse;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $bannerService = new BannerService(bannerDataService: new BannerDataService($data));
        $bannerService->storeBanner();
        return redirect()->route('banner.index');
    }
}
