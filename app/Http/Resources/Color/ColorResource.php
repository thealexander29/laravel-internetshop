<?php

namespace App\Http\Resources\Color;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ColorResource",
    title: "Цвет",
    description: "Ресурс цвета",
    required: ["id", "title", "rgb_value"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 3),
        new OA\Property(property: "title", description: "Заголовок", type: "string", example: "Желтый"),
        new OA\Property(property: "rgb_value", description: "Значение RGB", type: "string", example: "ffff00"),
    ]
)]
class ColorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'title'     => $this->title,
            'rgb_value' => $this->rgb_value,
        ];
    }
}
