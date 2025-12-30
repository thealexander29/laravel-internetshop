<?php

namespace App\Http\Controllers\API\Product;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Product\IndexRequest;
use App\Http\Resources\Product\IndexProductResource;
use App\Services\Product\ProductService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class IndexController extends BaseController
{
    public function __invoke(IndexRequest $request): AnonymousResourceCollection
    {
        $data = $request->validated();
        $productService = new ProductService();
        $products = $productService->getProducts($data);
        return IndexProductResource::collection($products);
    }
}
