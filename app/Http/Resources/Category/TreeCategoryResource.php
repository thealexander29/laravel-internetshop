<?php

namespace App\Http\Resources\Category;

use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "TreeCategoryResource",
    title: "Дерево категории",
    description: "Ресурс дерева категории",
    required: ["id", "title", "code"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 7),
        new OA\Property(property: "title", description: "Заголовок", type: "string", example: "Мужская одежда"),
        new OA\Property(property: "code", description: "Код", type: "string", example: "men_clotles"),
        new OA\Property(
            property: "image_url",
            description: "Изображение",
            type: "string",
            example: "http://laravel-internetshop/storage/images/HyVIpMOfmLAEzFAJzD1886pqc8MtfGubI9095OlV.jpg"
        ),
        new OA\Property(
            property: "background_image_url",
            description: "Фоновое изображение",
            type: "string",
            example: "http://laravel-internetshop/storage/images/x85zMU19nQHFJxWRVQ3iEJMd5DdWtfn5SfEnwjfH.webp"
        ),
        new OA\Property(property: "active", description: "Активность", type: "boolean", example: 1),
        new OA\Property(
            property: "parent",
            description: "Родительская категория",
            ref: "#/components/schemas/CategoryResource"
        ),
        new OA\Property(
            property: "children",
            description: "Дочерние категории",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/ChildrenCategoryResource")
        ),
    ]
)]
class TreeCategoryResource extends CategoryResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'parent'   => new CategoryResource($this->getParent()),
            'children' => ChildrenCategoryResource::collection($this->getActiveChildren()),
        ]);
    }
}
