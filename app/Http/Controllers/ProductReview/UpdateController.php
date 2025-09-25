<?php

namespace App\Http\Controllers\ProductReview;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductReview\UpdateRequest;
use App\Models\ProductReview;
use Illuminate\Http\RedirectResponse;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request, ProductReview $productReview): RedirectResponse
    {
        $data = $request->validated();
        if (empty($data['active'])) {
            $data['active'] = 0;
        }
        $productReview->update($data);
        return redirect()->route('product_review.show', compact('productReview'));
    }
}
