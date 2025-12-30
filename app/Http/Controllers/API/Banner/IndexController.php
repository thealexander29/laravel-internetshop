<?php

namespace App\Http\Controllers\API\Banner;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Banner\IndexRequest;
use App\Http\Resources\Banner\BannerResource;
use App\Services\Banner\BannerService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class IndexController extends BaseController
{
    public function __invoke(IndexRequest $request): AnonymousResourceCollection
    {
        $data = $request->validated();
        $bannerService = new BannerService();
        $banners = $bannerService->getBanners($data);
        return BannerResource::collection($banners);
    }
}
