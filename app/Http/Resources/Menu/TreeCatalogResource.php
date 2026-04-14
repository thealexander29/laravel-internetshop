<?php

namespace App\Http\Resources\Menu;

use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "TreeCatalogResource",
    title: "Дерево меню каталога",
    description: "Ресурс дерева меню каталога",
    required: ["id", "title", "url", "type"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 2),
        new OA\Property(property: "title", description: "Заголовок", type: "string", example: "Мужские футболки"),
        new OA\Property(property: "url", description: "Ссылка", type: "string"),
        new OA\Property(property: "code", description: "Код", type: "string", example: "men_t-shirts"),
        new OA\Property(property: "type", description: "Тип", type: "string", example: "catalog"),
        new OA\Property(property: "active", description: "Активность", type: "boolean", example: 1),
        new OA\Property(property: "entity", description: "Сущность", type: "string", example: "category"),
        new OA\Property(
            property: "parent",
            description: "Родительская категория",
            ref: "#/components/schemas/CatalogResource"
        ),
        new OA\Property(
            property: "children",
            description: "Дочерние категории",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/ChildrenCatalogResource")
        ),
    ]
)]
class TreeCatalogResource extends CatalogResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'parent'   => new CatalogResource($this->getParent()),
            'children' => ChildrenCatalogResource::collection($this->getActiveChildren()),
        ]);
    }
}
