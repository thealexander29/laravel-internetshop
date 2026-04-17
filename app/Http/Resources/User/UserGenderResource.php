<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "UserGenderResource",
    title: "Пол",
    description: "Ресурс пола",
    required: ["id", "title"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 1),
        new OA\Property(property: "title", description: "Заголовок", type: "string", example: "Мужской"),
    ]
)]
class UserGenderResource extends JsonResource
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
            'title' => $this->title,
        ];
    }
}
