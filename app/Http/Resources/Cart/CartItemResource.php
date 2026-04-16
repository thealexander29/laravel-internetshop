<?php

namespace App\Http\Resources\Cart;

use App\Http\Resources\Product\ShowProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "CartItemResource",
    title: "Продукты в корзине",
    description: "Ресурс продуктов в корзине",
    properties: [
        new OA\Property(
            property: "product",
            description: "Продукт",
            ref: "#/components/schemas/ShowProductResource"
        ),
        new OA\Property(property: "quantity", description: "Количество", type: "integer", example: 2),
        new OA\Property(property: "sub_total", description: "Цена без скидки", type: "float", example: 1200),
        new OA\Property(property: "discount", description: "Размер скидки", type: "float", example: 200),
        new OA\Property(property: "total", description: "Итоговая цена", type: "float", example: 1000),
        new OA\Property(
            property: "print_sub_total",
            description: "Цена без скидки для отображения",
            type: "string",
            example: "$1200"
        ),
        new OA\Property(
            property: "print_discount",
            description: "Размер скидки для отображения",
            type: "string",
            example: "-$200"
        ),
        new OA\Property(
            property: "print_total",
            description: "Итоговая цена для отображения",
            type: "string",
            example: "$1000"
        ),
    ]
)]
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
