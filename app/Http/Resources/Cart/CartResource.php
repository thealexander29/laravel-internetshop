<?php

namespace App\Http\Resources\Cart;

use App\Http\Resources\Payment\PaymentResource;
use App\Http\Resources\Shipping\ShippingResource;
use App\Services\Order\OrderService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "CartResource",
    title: "Корзина",
    description: "Ресурс корзины",
    required: ["cart", "totals", "print_totals"],
    properties: [
        new OA\Property(
            property: "cart",
            description: "Продукты в корзине",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/CartItemResource")
        ),
        new OA\Property(
            property: "shippings",
            description: "Доступные способы доставки",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/ShippingResource")
        ),
        new OA\Property(property: "shipping", description: "ID способа доставки", type: "integer", example: 1),
        new OA\Property(
            property: "payments",
            description: "Доступные способы оплаты",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/PaymentResource")
        ),
        new OA\Property(property: "payment", description: "ID способа оплаты", type: "integer", example: 1),
        new OA\Property(
            property: "need_address",
            description: "Обязательность ввода адреса",
            type: "boolean",
            example: false
        ),
        new OA\Property(
            property: "totals",
            description: "Стоимость заказа",
            properties: [
                new OA\Property(
                    property: "sub_total",
                    description: "Стоимость корзины",
                    type: "float",
                    example: 1200
                ),
                new OA\Property(
                    property: "discount",
                    description: "Размер скидки",
                    type: "float",
                    example: 200
                ),
                new OA\Property(
                    property: "delivery",
                    description: "Стоимость доставки",
                    type: "float",
                    example: 0
                ),
                new OA\Property(
                    property: "total",
                    description: "Итоговая стоимость заказа",
                    type: "float",
                    example: 1000
                ),
            ],
            type: "object"
        ),
        new OA\Property(
            property: "print_totals",
            description: "Стоимость заказа для отображения",
            properties: [
                new OA\Property(
                    property: "sub_total",
                    description: "Стоимость корзины для отображения",
                    type: "string",
                    example: "$1200"
                ),
                new OA\Property(
                    property: "discount",
                    description: "Размер скидки для отображения",
                    type: "string",
                    example: "$200"
                ),
                new OA\Property(
                    property: "delivery",
                    description: "Стоимость доставки для отображения",
                    type: "string",
                    example: "$0"
                ),
                new OA\Property(
                    property: "total",
                    description: "Итоговая стоимость заказа для отображения",
                    type: "string",
                    example: "$1000"
                ),
            ],
            type: "object"
        ),
    ]
)]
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
