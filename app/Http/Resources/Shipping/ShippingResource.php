<?php

namespace App\Http\Resources\Shipping;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShippingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $this->initOrderService($request->post());
        return [
            'id'           => $this->id,
            'code'         => $this->code,
            'title'        => $this->title,
            'cost'         => $this->cost,
            'is_default'   => $this->is_default,
            'need_address' => $this->need_address,
            'is_valid'     => $this->is_valid,
        ];
    }
}
