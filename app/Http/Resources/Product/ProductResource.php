<?php

namespace App\Http\Resources\Product;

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
            'new'             => $this->new,
            'hit'             => $this->hit,
            'sale'            => $this->sale,
            'print_sale'      => $this->printSale,
            'active'          => $this->active,
        ];
    }
}
