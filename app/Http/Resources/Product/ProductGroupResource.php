<?php

namespace App\Http\Resources\Product;

use App\Http\Resources\Color\ColorResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ProductGroupResource",
    title: "Группа продукта",
    description: "Ресурс группы продукта",
    required: ["id", "sku", "colors"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 14),
        new OA\Property(property: "sku", description: "SKU", type: "string", example: "yellow_shorts"),
        new OA\Property(
            property: "colors",
            description: "Цвета",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/ColorResource")
        ),
    ]
)]
class ProductGroupResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'     => $this->id,
            'sku'    => $this->sku,
            'colors' => ColorResource::collection($this->getColors()),
        ];
    }
}
