<?php

namespace App\Http\Controllers\API\Product;

use App\Http\Controllers\API\BaseController;
use App\Http\Resources\Product\ProductResource;
use App\Services\Product\ProductService;

class ShowController extends BaseController
{
    public function __invoke(string $sku): ProductResource
    {
        $productService = new ProductService();
        $product = $productService->getProductBySku($sku);
        return new ProductResource($product);
    }
}
