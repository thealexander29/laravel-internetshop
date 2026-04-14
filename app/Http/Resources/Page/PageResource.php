<?php

namespace App\Http\Resources\Page;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "PageResource",
    title: "Страница сайта",
    description: "Ресурс страницы сайта",
    required: ["id", "title", "code"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 2),
        new OA\Property(property: "title", description: "Заголовок", type: "string", example: "Каталог"),
        new OA\Property(property: "code", description: "Код", type: "string", example: "category.index"),
        new OA\Property(
            property: "background_image_url",
            description: "Фоновое изображение",
            type: "string",
            example: "http://laravel-internetshop/storage/images/TRTWBg7hVqgFGnXbKZyF0nsbGGUxbgCGbptlAwkW.jpg"
        ),
        new OA\Property(
            property: "parent",
            description: "Родительская страница сайта",
            type: "object",
            example: null
        ),
        new OA\Property(property: "content", description: "Контент", type: "string", example: "Контент страницы"),
    ]
)]
class PageResource extends JsonResource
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
            'background_image_url' => $this->backgroundImageUrl,
            'parent'               => new PageResource($this->getParent()),
            'content'              => $this->content,
        ];
    }
}
