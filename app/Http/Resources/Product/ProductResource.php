<?php

namespace App\Http\Resources\Product;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ProductResource",
    title: "Продукт",
    description: "Основной ресурс продукта",
    required: ["id", "title", "description", "content", "sku"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 8),
        new OA\Property(property: "title", description: "Заголовок", type: "string", example: "Футболка розовая"),
        new OA\Property(
            property: "description",
            description: "Описание",
            type: "string",
            example: "Футболка розового цвета"
        ),
        new OA\Property(
            property: "content",
            description: "Контент",
            type: "string",
            example: "Футболка розового цвета!"
        ),
        new OA\Property(property: "sku", description: "SKU", type: "string", example: "pink_t-shirt"),
        new OA\Property(
            property: "image_url",
            description: "Изображение",
            type: "string",
            example: "http://laravel-internetshop/storage/images/3KYqF907no2dGt4geQRo5kUql8wY7WFQt8UKCfLT.jpg"
        ),
        new OA\Property(property: "price", description: "Цена", type: "integer", example: 500),
        new OA\Property(property: "print_price", description: "Цена для отображения", type: "string", example: "$500"),
        new OA\Property(property: "old_price", description: "Старая цена", type: "integer", example: 600),
        new OA\Property(
            property: "print_old_price",
            description: "Старая цена для отображения",
            type: "string",
            example: "$600"
        ),
        new OA\Property(property: "count", description: "Количество", type: "integer", example: 10),
        new OA\Property(property: "new", description: "Новинка", type: "boolean", example: 1),
        new OA\Property(property: "hit", description: "Хит", type: "boolean", example: 1),
        new OA\Property(property: "sale", description: "Со скидкой", type: "boolean", example: 1),
        new OA\Property(property: "print_sale", description: "Размер скидки", type: "string", example: "-16%"),
        new OA\Property(property: "active", description: "Активность", type: "boolean", example: 1),
    ]
)]
class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'title'           => $this->title,
            'description'     => $this->description,
            'content'         => $this->content,
            'sku'             => $this->sku,
            'image_url'       => $this->imageUrl,
            'price'           => $this->price,
            'print_price'     => $this->printPrice,
            'old_price'       => $this->old_price,
            'print_old_price' => $this->printOldPrice,
            'count'           => $this->count,
            'new'             => $this->new,
            'hit'             => $this->hit,
            'sale'            => $this->sale,
            'print_sale'      => $this->printSale,
            'active'          => $this->active,
        ];
    }
}
