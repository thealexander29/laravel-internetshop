<?php

namespace App\Http\Controllers\API\Product;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Product\FilterRequest;
use App\Http\Resources\Product\FilterListResource;
use App\Services\Product\ProductService;
use Illuminate\Http\JsonResponse;

class FilterListController extends BaseController
{
    public function __invoke(FilterRequest $request, ProductService $productService): JsonResponse
    {
        $data = $request->validated();
        return response()->json(new FilterListResource($productService->getFilterData($data)));
    }
}
