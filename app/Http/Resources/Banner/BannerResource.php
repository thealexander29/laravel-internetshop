<?php

namespace App\Http\Resources\Banner;

use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\Product\ShowProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "BannerResource",
    title: "Баннер",
    description: "Ресурс баннера",
    required: ["id", "title", "image_url"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 1),
        new OA\Property(property: "title", description: "Заголовок", type: "string", example: "Добро пожаловать в Магазинчик!"),
        new OA\Property(
            property: "image_url",
            description: "Изображение",
            type: "string",
            example: "images/5aJ8UVCtkZnlMUoyCZ4APejmKjT5z3iASlrDO4lX.jpg"
        ),
        new OA\Property(
            property: "content",
            description: "Контент",
            type: "string",
            example: "Это новый интернет магазин на <span>Laravel</span>"
        ),
        new OA\Property(property: "button_text", description: "Текст на кнопке", type: "string", example: "Перейти в каталог"),
        new OA\Property(property: "button_url", description: "Ссылка на кнопке", type: "string", example: "/catalog"),
        new OA\Property(
            property: "product",
            description: "Продукт",
            ref: "#/components/schemas/ShowProductResource"
        ),
        new OA\Property(
            property: "category",
            description: "Категория",
            ref: "#/components/schemas/CategoryResource"
        ),
        new OA\Property(property: "type", description: "Тип", type: "string", example: "main"),
        new OA\Property(property: "active", description: "Активность", type: "boolean", example: 1),
    ]
)]
class BannerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'image_url'   => $this->imageUrl,
            'content'     => $this->content,
            'button_text' => $this->button_text,
            'button_url'  => $this->button_url,
            'product'     => new ShowProductResource($this->getProduct()),
            'category'    => new CategoryResource($this->getCategory()),
            'type'        => $this->type,
            'active'      => $this->active,
        ];
    }
}
