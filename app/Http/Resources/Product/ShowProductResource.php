<?php

namespace App\Http\Resources\Product;

use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\ProductReview\ProductReviewResource;
use App\Http\Resources\Tag\TagResource;
use Illuminate\Http\Request;

class ShowProductResource extends ProductResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $group = $this->getGroup();
        $activeProductReviews = $this->getActiveProductReviews();
        return array_merge(parent::toArray($request), [
            'category'        => new CategoryResource($this->getCategory()),
            'product_images'  => ProductImageResource::collection($this->getProductImages()),
            'group_products'  => $group ? ProductGroupResource::collection($group->getActiveProducts()) : [],
            'tags'            => TagResource::collection($this->getTags()),
            'reviews'         => ProductReviewResource::collection($activeProductReviews),
            'count_reviews'   => count($activeProductReviews),
            'average_rating'  => $this->getAverageRating(),
        ]);
    }
}
