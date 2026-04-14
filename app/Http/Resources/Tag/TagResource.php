<?php

namespace App\Http\Resources\Tag;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "TagResource",
    title: "Тег",
    description: "Ресурс тега",
    required: ["id", "title"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 2),
        new OA\Property(property: "title", description: "Заголовок", type: "string", example: "Одежка"),
    ]
)]
class TagResource extends JsonResource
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
