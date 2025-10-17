<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreRequest;
use App\Services\Product\ProductDataService;
use App\Services\Product\ProductService;
use Illuminate\Http\RedirectResponse;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $productService = new ProductService(productDataService: new ProductDataService($data));
        $productService->storeProduct();
        return redirect()->route('product.index');
    }
}
