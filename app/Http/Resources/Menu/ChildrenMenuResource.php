<?php

namespace App\Http\Resources\Menu;

use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ChildrenMenuResource",
    title: "Дочерний пункт меню",
    description: "Ресурс дочернего пункта меню",
    required: ["id", "title", "url", "type"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 10),
        new OA\Property(property: "title", description: "Заголовок", type: "string", example: "Редактировать профиль"),
        new OA\Property(property: "url", description: "Ссылка", type: "string", example: "/personal/edit"),
        new OA\Property(property: "code", description: "Код", type: "string"),
        new OA\Property(property: "type", description: "Тип", type: "string", example: "footer_information"),
        new OA\Property(property: "active", description: "Активность", type: "boolean", example: 1),
        new OA\Property(property: "entity", description: "Сущность", type: "string", example: "menu"),
        new OA\Property(
            property: "children",
            description: "Дочерние пункты меню",
            type: "array",
            items: new OA\Items(type: "object"),
            example: []
        ),
    ]
)]
class ChildrenMenuResource extends MenuResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'children' => self::collection($this->getActiveChildren()),
        ]);
    }
}
