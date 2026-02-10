<?php

namespace App\Http\Controllers\API\Product;

use App\Http\Controllers\API\BaseController;
use App\Http\Resources\Product\ShowProductResource;
use App\Services\Product\ProductService;

class ShowController extends BaseController
{
    public function __invoke(string $sku): ShowProductResource
    {
        $productService = new ProductService();
        $product = $productService->getProductBySku($sku);
        return new ShowProductResource($product);
    }
}
