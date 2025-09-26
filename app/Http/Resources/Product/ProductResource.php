<?php

namespace App\Http\Resources\Product;

use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\ProductReview\ProductReviewResource;
use App\Http\Resources\Tag\TagResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $products = Product::where('group_id', $this->group_id)->get();
        return [
            'id'             => $this->id,
            'title'          => $this->title,
            'description'    => $this->description,
            'content'        => $this->content,
            'image_url'      => $this->imageUrl,
            'price'          => $this->price,
            'count'          => $this->count,
            'is_published'   => $this->is_published,
            'category'       => new CategoryResource($this->category),
            'product_images' => ProductImageResource::collection($this->productImages),
            'group_products' => ProductMinResource::collection($products),
            'tags'           => TagResource::collection($this->tags),
            'reviews'        => ProductReviewResource::collection($this->productActiveReviews),
            'count_reviews'  => count($this->productActiveReviews),
            'average_rating' => $this->averageRating,
        ];
    }
}
