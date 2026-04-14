<?php

namespace App\Http\Resources\Category;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "CategoryResource",
    title: "Категория",
    description: "Ресурс категории",
    required: ["id", "title", "code"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 18),
        new OA\Property(property: "title", description: "Заголовок", type: "string", example: "Мужчинам"),
        new OA\Property(property: "code", description: "Код", type: "string", example: "men"),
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
    ]
)]
class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                   => $this->id,
            'title'                => $this->title,
            'code'                 => $this->code,
            'image_url'            => $this->imageUrl,
            'background_image_url' => $this->backgroundImageUrl,
            'active'               => $this->active,
        ];
    }
}
