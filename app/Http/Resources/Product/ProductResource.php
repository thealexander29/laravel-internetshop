<?php

namespace App\Http\Resources\Product;

use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\ProductReview\ProductReviewResource;
use App\Http\Resources\Tag\TagResource;
use App\Models\Product;
use App\Services\Product\ProductService;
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
        $group = $this->getGroup();
        $activeProductReviews = $this->getActiveProductReviews();
        return [
            'id'              => $this->id,
            'title'           => $this->title,
            'description'     => $this->description,
            'content'         => $this->content,
            'sku'             => $this->sku,
            'image_url'       => $this->imageUrl,
            'price'           => $this->price,
            'print_price'     => $this->printPrice,
            'old_price'       => $this->old_price,
            'print_old_price' => $this->printOldPrice,
            'count'           => $this->count,
            'category'        => new CategoryResource($this->getCategory()),
            'product_images'  => ProductImageResource::collection($this->getProductImages()),
            'group_products'  => $group ? ProductGroupResource::collection($group->getActiveProducts()) : [],
            'tags'            => TagResource::collection($this->getTags()),
            'reviews'         => ProductReviewResource::collection($activeProductReviews),
            'count_reviews'   => count($activeProductReviews),
            'average_rating'  => $this->averageRating,
            'new'             => $this->new,
            'hit'             => $this->hit,
            'sale'            => $this->sale,
            'print_sale'      => $this->printSale,
        ];
    }
}
