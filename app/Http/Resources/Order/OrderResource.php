<?php

namespace App\Http\Resources\Order;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "OrderResource",
    title: "Заказ",
    description: "Ресурс заказа",
    required: [
        "id",
        "user_id",
        "shipping_title",
        "payment_title",
        "order_status",
        "payment_status",
        "sub_total",
        "discount",
        "delivery",
        "total",
        "products",
        "can_click",
        "can_cancel",
        "can_pay",
        "date_added",
    ],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 1),
        new OA\Property(property: "user_id", description: "ID пользователя", type: "integer", example: 1),
        new OA\Property(
            property: "shipping_title",
            description: "Способ доставки",
            type: "string",
            example: "Самовывоз"
        ),
        new OA\Property(
            property: "payment_title",
            description: "Способ оплаты",
            type: "string",
            example: "Оплата при получении"
        ),
        new OA\Property(
            property: "order_status",
            description: "Статус заказа",
            type: "string",
            example: "Создан"
        ),
        new OA\Property(
            property: "payment_status",
            description: "Статус оплаты",
            type: "string",
            example: "Не оплачен"
        ),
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
        new OA\Property(
            property: "products",
            description: "Продукты заказа",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/OrderProductResource")
        ),
        new OA\Property(
            property: "can_click",
            description: "Флаг доступа к доставке кликом",
            type: "boolean",
            example: false
        ),
        new OA\Property(
            property: "can_cancel",
            description: "Флаг доступа к отмене заказа",
            type: "boolean",
            example: true
        ),
        new OA\Property(
            property: "can_pay",
            description: "Флаг доступа к оплате заказа",
            type: "boolean",
            example: false
        ),
        new OA\Property(
            property: "date_added",
            description: "Дата создания",
            type: "string",
            example: "01.01.2025 12:00"
        ),
    ]
)]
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
            'products'       => OrderProductResource::collection($this->products),
            'can_click'      => $this->canUserClick,
            'can_cancel'     => $this->canUserCancel,
            'can_pay'        => $this->canUserPay,
            'date_added'     => date('d.m.Y H:i', strtotime($this->created_at)),
        ];
    }
}
