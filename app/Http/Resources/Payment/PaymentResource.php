<?php

namespace App\Http\Resources\Payment;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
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
            'id'         => $this->id,
            'code'       => $this->code,
            'title'      => $this->title,
            'is_default' => $this->is_default,
            'is_valid'   => $this->is_valid,
        ];
    }
}
