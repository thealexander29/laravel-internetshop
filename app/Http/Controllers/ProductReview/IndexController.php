<?php

namespace App\Http\Controllers\ProductReview;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductReview\FilterRequest;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View|RedirectResponse
    {
        $data = ProductReview::getData($request);
        if (ProductReview::isValidData($data) === false) {
            return redirect()->route('product_review.index');
        }
        $productReviews = ProductReview::getByData($data, true);
        $products = Product::all();
        return view('product_review.index', compact('data', 'productReviews', 'products'));
    }
}
