<?php

namespace App\Http\Resources\Order;

use App\Http\Resources\Product\ProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "OrderProductResource",
    title: "Продукты заказа",
    description: "Ресурс продуктов заказа",
    properties: [
        new OA\Property(
            property: "product",
            description: "Продукт",
            ref: "#/components/schemas/ProductResource"
        ),
        new OA\Property(property: "title", description: "Заголовок", type: "string", example: "Футболка розовая"),
        new OA\Property(property: "sku", description: "SKU", type: "string", example: "pink_t-shirt"),
        new OA\Property(
            property: "image_url",
            description: "Изображение",
            type: "string",
            example: "http://laravel-internetshop/storage/images/3KYqF907no2dGt4geQRo5kUql8wY7WFQt8UKCfLT.jpg"
        ),
        new OA\Property(property: "price", description: "Цена", type: "integer", example: 500),
        new OA\Property(property: "old_price", description: "Старая цена", type: "integer", example: 600),
        new OA\Property(property: "quantity", description: "Количество", type: "integer", example: 2),
        new OA\Property(property: "sub_total", description: "Цена без скидки", type: "float", example: 1200),
        new OA\Property(property: "discount", description: "Размер скидки", type: "float", example: 200),
        new OA\Property(property: "total", description: "Итоговая цена", type: "float", example: 1000),
    ]
)]
class OrderProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'product'   => new ProductResource($this->getProduct()),
            'title'     => $this->title,
            'sku'       => $this->sku,
            'image_url' => $this->imageUrl,
            'price'     => $this->price,
            'old_price' => $this->old_price,
            'quantity'  => $this->quantity,
            'sub_total' => $this->sub_total,
            'discount'  => $this->discount,
            'total'     => $this->total,
        ];
    }
}
