<?php

namespace App\Http\Resources\Product;

use App\Http\Resources\Category\CategoryResource;
use Illuminate\Http\Request;

class IndexProductResource extends ProductResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'category'        => new CategoryResource($this->getCategory()),
            'count_reviews'   => count($this->getActiveProductReviews()),
            'average_rating'  => $this->getAverageRating(),
        ]);
    }
}
