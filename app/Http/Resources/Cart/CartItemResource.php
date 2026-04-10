<?php

namespace App\Http\Resources\Cart;

use App\Http\Resources\Order\OrderProductResource;
use App\Http\Resources\Product\ShowProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'product'         => isset($this['product']) ? new ShowProductResource($this['product']) : null,
            'quantity'        => $this['quantity'] ?? null,
            'sub_total'       => $this['sub_total'] ?? null,
            'discount'        => $this['discount'] ?? null,
            'total'           => $this['total'] ?? null,
            'print_sub_total' => $this['print_sub_total'] ?? null,
            'print_discount'  => $this['print_discount'] ?? null,
            'print_total'     => $this['print_total'] ?? null,
        ];
    }
}
