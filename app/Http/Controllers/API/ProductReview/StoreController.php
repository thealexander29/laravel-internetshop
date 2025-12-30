<?php

namespace App\Http\Controllers\API\ProductReview;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\ProductReview\StoreRequest;
use App\Http\Resources\ProductReview\ProductReviewResource;
use App\Models\ProductReview;
use Illuminate\Http\JsonResponse;

class StoreController extends BaseController
{
    public function __invoke(StoreRequest $request): JsonResponse|ProductReviewResource
    {
        $data = $request->validated();
        $productReview = $this->find($data);
        $productReview = $productReview ? $this->update($productReview, $data) : $this->store($data);
        return new ProductReviewResource($productReview);
    }

    private function find(array $data): ?ProductReview
    {
        $productReviewId = (int)($data['product_review_id'] ?? 0);
        $query = ProductReview::query();
        return $query->find($productReviewId) ?? $query->where([
            'product_id' => (int)$data['product_id'],
            'user_id'    => auth()->user()->id,
        ])->first();
    }

    private function store(array $data): ProductReview
    {
        return ProductReview::create([
            'product_id' => $data['product_id'],
            'user_id'    => auth()->user()->id,
            'user_name'  => $data['user_name'],
            'rating'     => $data['rating'],
            'title'      => $data['title'],
            'review'     => $data['review'],
        ]);
    }

    private function update(ProductReview $productReview, array $data): ProductReview
    {
        $productReview->update([
            'user_name' => $data['user_name'],
            'rating'    => $data['rating'],
            'title'     => $data['title'],
            'review'    => $data['review'],
            'active'    => 0,
        ]);
        return $productReview;
    }
}
