<?php

namespace App\Http\Resources\Menu;

use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ChildrenCatalogResource",
    title: "Дочерний пункт меню каталога",
    description: "Ресурс дочерних пунктов меню каталога",
    required: ["id", "title", "url", "type"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 3),
        new OA\Property(property: "title", description: "Заголовок", type: "string", example: "Мужские шорты"),
        new OA\Property(property: "url", description: "Ссылка", type: "string"),
        new OA\Property(property: "code", description: "Код", type: "string", example: "men_shorts"),
        new OA\Property(property: "type", description: "Тип", type: "string", example: "catalog"),
        new OA\Property(property: "active", description: "Активность", type: "boolean", example: 1),
        new OA\Property(property: "entity", description: "Сущность", type: "string", example: "category"),
        new OA\Property(
            property: "children",
            description: "Дочерние пункты меню",
            type: "array",
            items: new OA\Items(type: "object"),
            example: []
        ),
    ]
)]
class ChildrenCatalogResource extends CatalogResource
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
