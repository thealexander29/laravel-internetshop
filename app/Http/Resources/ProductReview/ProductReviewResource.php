<?php

namespace App\Http\Resources\ProductReview;

use App\Http\Resources\Product\IndexProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ProductReviewResource",
    title: "Отзыв на продукт",
    description: "Ресурс отзыва на продукт",
    required: ["id", "product_id", "product", "user_name", "rating", "title", "review", "date_added"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 1),
        new OA\Property(property: "product_id", description: "ID продукта", type: "integer", example: 8),
        new OA\Property(
            property: "product",
            description: "Продукт",
            ref: "#/components/schemas/IndexProductResource"
        ),
        new OA\Property(property: "user_name", description: "Имя автора", type: "string", example: "Администратор магазина"),
        new OA\Property(property: "rating", description: "Рейтинг", type: "integer", example: 4),
        new OA\Property(property: "title", description: "Заголовок", type: "string", example: "Хороший товар"),
        new OA\Property(
            property: "review",
            description: "Отзыв",
            type: "string",
            example: "Полезный и удобный товар, рекомендую"
        ),
        new OA\Property(property: "date_added", description: "Дата создания", type: "string", example: "23.09.2025"),
    ]
)]
class ProductReviewResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'product_id' => $this->product_id,
            'product'    => new IndexProductResource($this->getProduct()),
            'user_name'  => $this->user_name,
            'rating'     => $this->rating,
            'title'      => $this->title,
            'review'     => $this->review,
            'date_added' => date('d.m.Y', strtotime($this->created_at)),
        ];
    }
}
