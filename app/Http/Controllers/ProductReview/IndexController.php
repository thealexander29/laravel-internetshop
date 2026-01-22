<?php

namespace App\Http\Controllers\ProductReview;

use App\Http\Controllers\Controller;
use App\Http\Requests\Entity\FilterRequest;
use App\Models\ProductReview;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View
    {
        $data = ProductReview::getData($request);
        $productReviews = ProductReview::getByData($data);
        return view('product_review.index', compact('data', 'productReviews'));
    }
}
