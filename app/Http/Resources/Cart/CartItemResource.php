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
        $result = [];
        if (isset($this['order_product'])) {
            $result['order_product'] = new OrderProductResource($this['order_product']);
        }
        if (isset($this['product'])) {
            $result['product'] = new ShowProductResource($this['product']);
        }
        return array_merge($result, [
            'quantity'        => $this['quantity'] ?? null,
            'sub_total'       => $this['sub_total'] ?? null,
            'discount'        => $this['discount'] ?? null,
            'total'           => $this['total'] ?? null,
            'print_sub_total' => $this['print_sub_total'] ?? null,
            'print_discount'  => $this['print_discount'] ?? null,
            'print_total'     => $this['print_total'] ?? null,
        ]);
    }
}
