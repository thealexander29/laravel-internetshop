<?php

namespace App\Http\Resources\Menu;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "MenuResource",
    title: "Пункт меню",
    description: "Ресурс пункта меню",
    required: ["id", "title", "url", "type"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 3),
        new OA\Property(property: "title", description: "Заголовок", type: "string", example: "Главная"),
        new OA\Property(property: "url", description: "Ссылка", type: "string", example: "/"),
        new OA\Property(property: "code", description: "Код", type: "string"),
        new OA\Property(property: "type", description: "Тип", type: "string", example: "footer_useful"),
        new OA\Property(property: "active", description: "Активность", type: "boolean", example: 1),
        new OA\Property(property: "entity", description: "Сущность", type: "string", example: "menu"),
    ]
)]
class MenuResource extends JsonResource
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
            'title'  => $this->title,
            'url'    => $this->url,
            'code'   => $this->code,
            'type'   => $this->type,
            'active' => $this->active,
            'entity' => 'menu',
        ];
    }
}
