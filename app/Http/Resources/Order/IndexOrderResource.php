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
            'shipping_title' => $this->getShipping()?->title,
            'payment_title'  => $this->getPayment()?->title,
            'order_status'   => $this->status_info['title'],
            'payment_status' => $this->payment_status_info['title'],
            'total_price'    => $this->total_price,
            'products'       => OrderProductResource::collection($this->products),
            'can_click'      => $this->canUserClick,
            'can_cancel'     => $this->canUserCancel,
            'can_pay'        => $this->canUserPay,
            'date_added'     => date('d.m.Y H:i', strtotime($this->created_at)),
        ];
    }
}
