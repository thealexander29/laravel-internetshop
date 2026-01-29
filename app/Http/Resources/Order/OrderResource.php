<?php

namespace App\Http\Resources\Order;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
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
            'shipping_title' => $this->shippingTitle,
            'payment_title'  => $this->paymentTitle,
            'order_status'   => $this->statusTitle,
            'payment_status' => $this->paymentStatusTitle,
            'sub_total'      => $this->sub_total,
            'discount'       => $this->discount,
            'delivery'       => $this->delivery,
            'total'          => $this->total,
            'products'       => OrderProductResource::collection($this->activeProducts),
            'can_click'      => $this->canUserClick,
            'can_cancel'     => $this->canUserCancel,
            'can_pay'        => $this->canUserPay,
            'date_added'     => date('d.m.Y H:i', strtotime($this->created_at)),
        ];
    }
}
