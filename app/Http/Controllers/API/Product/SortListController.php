<?php

namespace App\Http\Controllers\API\Product;

use App\Http\Controllers\API\BaseController;
use App\Models\Product;
use App\Services\Product\ProductService;
use Illuminate\Http\JsonResponse;

class SortListController extends BaseController
{
    public function __invoke(Product $product): JsonResponse
    {
        $productService = new ProductService();
        return response()->json($productService->getSortData());
    }
}
