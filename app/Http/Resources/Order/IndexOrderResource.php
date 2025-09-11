<?php

namespace App\Http\Resources\Order;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IndexOrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'user_id'        => $this->user_id,
            'total_price'    => $this->total_price,
            'payment_status' => $this->payment_status,
            'products'       => $this->getOrderProducts(),
            'can_click'      => $this->canUserClick,
            'can_cancel'     => $this->canUserCancel,
            'can_pay'        => $this->canUserPay,
        ];
    }
}
