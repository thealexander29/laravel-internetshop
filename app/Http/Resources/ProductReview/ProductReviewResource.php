<?php

namespace App\Http\Resources\ProductReview;

use App\Http\Resources\Product\IndexProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductReviewResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'product_id' => $this->product_id,
            'product'    => new IndexProductResource($this->getProduct()),
            'user_name'  => $this->user_name,
            'rating'     => $this->rating,
            'title'      => $this->title,
            'review'     => $this->review,
            'date_added' => date('d.m.Y', strtotime($this->created_at)),
        ];
    }
}
