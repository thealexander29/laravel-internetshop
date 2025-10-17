<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\UpdateRequest;
use App\Models\Product;
use App\Services\Product\ProductDataService;
use App\Services\Product\ProductService;
use Illuminate\Http\RedirectResponse;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        $productService = new ProductService($product, new ProductDataService($data));
        $product = $productService->updateProduct();
        return redirect()->route('product.show', compact('product'));
    }
}
