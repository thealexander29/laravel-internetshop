<?php

namespace App\Http\Controllers\API\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Product\TabsRequest;
use App\Services\Product\ProductService;
use Illuminate\Http\JsonResponse;

class TabsController extends Controller
{
    public function __invoke(TabsRequest $request): JsonResponse
    {
        $data = $request->validated();
        $productService = new ProductService();
        $productTabs = $productService->getProductTabs($data);
        return response()->json($productTabs);
    }
}
