<?php

namespace App\Http\Resources\Menu;

use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "TreeMenuResource",
    title: "Дерево пункта меню",
    description: "Ресурс дерева пункта меню",
    required: ["id", "title", "url", "type"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 5),
        new OA\Property(property: "title", description: "Заголовок", type: "string", example: "Личный кабинет"),
        new OA\Property(property: "url", description: "Ссылка", type: "string", example: "/personal"),
        new OA\Property(property: "code", description: "Код", type: "string"),
        new OA\Property(property: "type", description: "Тип", type: "string", example: "footer_information"),
        new OA\Property(property: "active", description: "Активность", type: "boolean", example: 1),
        new OA\Property(property: "entity", description: "Сущность", type: "string", example: "menu"),
        new OA\Property(
            property: "parent",
            description: "Родительский пункт меню",
            ref: "#/components/schemas/MenuResource"
        ),
        new OA\Property(
            property: "children",
            description: "Дочерние пункты меню",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/ChildrenMenuResource")
        ),
    ]
)]
class TreeMenuResource extends MenuResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'parent'   => new MenuResource($this->getParent()),
            'children' => ChildrenMenuResource::collection($this->getActiveChildren()),
        ]);
    }
}
