<?php

namespace App\Http\Resources\Shipping;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ShippingResource",
    title: "Способ доставки",
    description: "Ресурс способа доставки",
    required: ["id", "code", "title"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 1),
        new OA\Property(property: "code", description: "Код", type: "string", example: "pickup"),
        new OA\Property(property: "title", description: "Заголовок", type: "string", example: "Самовывоз"),
    ]
)]
class ShippingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'    => $this->id,
            'code'  => $this->code,
            'title' => $this->title,
        ];
    }
}
