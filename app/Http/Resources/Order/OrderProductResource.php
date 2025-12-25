<?php

namespace App\Http\Resources\Order;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $product = $this->product;
        return [
            'product'        => [
                'id'     => $this->product_id,
                'sku'    => $product->sku,
                'active' => $product->active,
            ],
            'title'          => $this->title,
            'sku'            => $this->sku,
            'image_url'      => $this->imageUrl,
            'price'          => $this->price,
            'old_price'      => $this->old_price,
            'quantity'       => $this->quantity,
            'sub_total'      => $this->sub_total,
            'discount'       => $this->discount,
            'total'          => $this->total,
        ];
    }
}
