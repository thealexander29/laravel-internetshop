<?php

namespace App\Http\Controllers\API\Product;

use App\Http\Controllers\API\BaseController;
use App\Services\Product\ProductService;
use Illuminate\Http\JsonResponse;

class SortListController extends BaseController
{
    public function __invoke(ProductService $productService): JsonResponse
    {
        return response()->json($productService->getSortData());
    }
}
