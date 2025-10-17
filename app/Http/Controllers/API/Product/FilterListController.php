<?php

namespace App\Http\Controllers\API\Product;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Product\ProductService;
use Illuminate\Http\JsonResponse;

class FilterListController extends Controller
{
    public function __invoke(Product $product): JsonResponse
    {
        $productService = new ProductService();
        return response()->json($productService->getFilterData());
    }
}
