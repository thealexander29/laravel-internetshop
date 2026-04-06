<?php

namespace App\Http\Resources\Cart;

use App\Http\Resources\Payment\PaymentResource;
use App\Http\Resources\Shipping\ShippingResource;
use App\Services\Order\OrderDataService;
use App\Services\Order\OrderService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var OrderService $this */
        $subTotal = $this->getSubTotal();
        $discount = $this->getDiscount();
        $delivery = $this->getDelivery();
        $total = $this->getTotal();
        return [
            'cart'         => CartItemResource::collection($this->getCartService()->getCart()),
            'shippings'    => ShippingResource::collection($this->getValidShippings()),
            'shipping'     => $this->getShippingService()?->getShipping()->id,
            'payments'     => PaymentResource::collection($this->getValidPayments()),
            'payment'      => $this->getPaymentService()?->getPayment()->id,
            'need_address' => $this->getShippingService()?->needAddress() ?? false,
            'totals'       => [
                'sub_total' => $subTotal,
                'discount'  => $discount,
                'delivery'  => $delivery,
                'total'     => $total,
            ],
            'print_totals' => [
                'sub_total' => $this->getPrintPrice($subTotal),
                'discount'  => $this->getPrintPrice($discount),
                'delivery'  => $this->getPrintPrice($delivery),
                'total'     => $this->getPrintPrice($total),
            ],
        ];
    }
}
