<?php

namespace App\Http\Resources\Product;

use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\Color\ColorResource;
use App\Http\Resources\Tag\TagResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "FilterListResource",
    title: "Параметры для фильтрации продуктов",
    description: "Ресурс параметров для фильтрации продуктов",
    properties: [
        new OA\Property(
            property: "categories",
            description: "Категории",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/CategoryResource")
        ),
        new OA\Property(
            property: "colors",
            description: "Цвета",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/ColorResource")
        ),
        new OA\Property(
            property: "tags",
            description: "Теги",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/TagResource")
        ),
        new OA\Property(
            property: "price",
            description: "Цена",
            properties: [
                new OA\Property(property: "max", type: "integer", example: 5000),
                new OA\Property(property: "min", type: "integer", example: 150),
            ],
            type: "object"
        ),
    ]
)]
class FilterListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'categories' => CategoryResource::collection($this['categories']),
            'colors'     => ColorResource::collection($this['colors']),
            'tags'       => TagResource::collection($this['tags']),
            'price'      => $this['price'],
        ];
    }
}
