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
        $product = Product::query()->where([
            ['sku', $sku],
            ProductService::getIsActiveCondition(),
        ])->firstOrFail();
        return new ProductResource($product);
    }
}
