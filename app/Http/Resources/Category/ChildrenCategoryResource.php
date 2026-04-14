<?php

namespace App\Http\Resources\Category;

use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ChildrenCategoryResource",
    title: "Дочерняя категория",
    description: "Ресурс дочерней категории",
    required: ["id", "title", "code"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 2),
        new OA\Property(property: "title", description: "Заголовок", type: "string", example: "Мужские футболки"),
        new OA\Property(property: "code", description: "Код", type: "string", example: "men_t-shirts"),
        new OA\Property(
            property: "image_url",
            description: "Изображение",
            type: "string",
            example: "http://laravel-internetshop/storage/images/golTEPnTyAg7U9cNKerPGteL6oBoKFwIFGpHvk7u.webp"
        ),
        new OA\Property(
            property: "background_image_url",
            description: "Фоновое изображение",
            type: "string",
            example: "http://laravel-internetshop/storage/images/WkSFBhyyFTzU6DXXSgW0XF0LIR4bdgEemHEwR9B7.webp"
        ),
        new OA\Property(property: "active", description: "Активность", type: "boolean", example: 1),
        new OA\Property(
            property: "children",
            description: "Дочерние категории",
            items: new OA\Items(type: "object"),
            example: []
        ),
    ]
)]
class ChildrenCategoryResource extends CategoryResource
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
