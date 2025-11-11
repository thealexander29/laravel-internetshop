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
        return [
            'product_id' => $this->product_id,
            'title'      => $this->title,
            'price'      => $this->price,
            'quantity'   => $this->quantity,
            'sub_total'  => $this->sub_total,
            'discount'   => $this->discount,
            'total'      => $this->total,
        ];
    }
}
