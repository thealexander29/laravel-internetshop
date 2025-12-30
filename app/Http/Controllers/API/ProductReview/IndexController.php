<?php

namespace App\Http\Controllers\API\ProductReview;

use App\Http\Controllers\API\BaseController;
use App\Http\Resources\ProductReview\ProductReviewResource;
use App\Models\ProductReview;
use App\Services\BaseService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class IndexController extends BaseController
{
    public function __invoke(): AnonymousResourceCollection
    {
        $baseService = new BaseService();
        $page = $baseService->getDefaultPage();
        $pageSize = $baseService->getDefaultPageSize();
        $productReviews = ProductReview::query()->orderBy('id', 'desc')->where([
            BaseService::getIsActiveCondition(),

        ])->paginate($pageSize, ['*'], 'page', $page);
        return ProductReviewResource::collection($productReviews);
    }
}
