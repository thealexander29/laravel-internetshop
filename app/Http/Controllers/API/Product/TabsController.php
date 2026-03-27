<?php

namespace App\Http\Controllers\API\Product;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Product\TabsRequest;
use App\Http\Resources\Product\TabsResource;
use App\Services\Product\ProductService;
use Illuminate\Http\JsonResponse;

class TabsController extends BaseController
{
    public function __invoke(TabsRequest $request, ProductService $productService): JsonResponse
    {
        $data = $request->validated();
        $productTabs = $productService->getProductTabs($data);
        return response()->json(new TabsResource($productTabs));
    }
}
