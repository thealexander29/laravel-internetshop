<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Product\ProductService;
use Illuminate\Http\RedirectResponse;

class DeleteController extends Controller
{
    public function __invoke(Product $product): RedirectResponse
    {
        $productService = new ProductService($product);
        $productService->deleteProduct();
        return redirect()->route('product.index');
    }
}
