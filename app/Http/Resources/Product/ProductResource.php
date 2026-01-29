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
        $groupProducts = Product::query()->whereNotNull('group_id')->where([
            ['group_id', $this->group_id],
            ProductService::getIsActiveCondition(),
        ])->get();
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
            'category'        => new CategoryResource($this->category),
            'product_images'  => ProductImageResource::collection($this->productImages),
            'group_products'  => ProductGroupResource::collection($groupProducts),
            'tags'            => TagResource::collection($this->tags),
            'reviews'         => ProductReviewResource::collection($this->activeProductReviews),
            'count_reviews'   => count($this->activeProductReviews),
            'average_rating'  => $this->averageRating,
            'new'             => $this->new,
            'hit'             => $this->hit,
            'sale'            => $this->sale,
            'print_sale'      => $this->printSale,
        ];
    }
}
