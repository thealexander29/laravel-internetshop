<?php

namespace App\Http\Controllers\API\Product;

use App\Http\Controllers\Controller;
use App\Http\Resources\Product\ProductResource;
use App\Models\Product;
use App\Services\Product\ProductService;

class ShowController extends Controller
{
    public function __invoke(string $sku): ProductResource
    {
        $productService = new ProductService();
        $product = $productService->getProductBySku($sku);
        return new ProductResource($product);
    }
}
