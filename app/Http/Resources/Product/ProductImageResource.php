<?php

namespace App\Http\Resources\Product;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ProductImageResource",
    title: "Изображение продукта",
    description: "Ресурс изображения продукта",
    required: ["id", "product_id", "url"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 1),
        new OA\Property(property: "product_id", description: "ID продукта", type: "integer", example: 8),
        new OA\Property(
            property: "url",
            description: "Ссылка на изображение",
            type: "string",
            example: "http://laravel-internetshop/storage/images/004jVwQcgQhHnheOS69HMyQGIM1Xfl1Ma0N1DYjI.webp"
        ),
    ]
)]
class ProductImageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'product_id' => $this->product_id,
            'url'        => $this->imageUrl,
        ];
    }
}
