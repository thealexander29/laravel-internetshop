<?php

namespace App\Http\Controllers\API\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Product\FilterRequest;
use App\Services\Product\ProductService;
use Illuminate\Http\JsonResponse;

class FilterListController extends Controller
{
    public function __invoke(FilterRequest $request): JsonResponse
    {
        $data = $request->validated();
        $productService = new ProductService();
        return response()->json($productService->getFilterData($data));
    }
}
