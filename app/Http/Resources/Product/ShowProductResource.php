<?php

namespace App\Http\Resources\Product;

use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\ProductReview\ProductReviewResource;
use App\Http\Resources\Tag\TagResource;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ShowProductResource",
    title: "Карточка продукта",
    description: "Ресурс карточки продукта",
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
        new OA\Property(
            property: "category",
            description: "Категория",
            ref: "#/components/schemas/CategoryResource"
        ),
        new OA\Property(
            property: "product_images",
            description: "Изображения",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/ProductImageResource")
        ),
        new OA\Property(
            property: "group_products",
            description: "Продукты группы",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/ProductGroupResource")
        ),
        new OA\Property(
            property: "tags",
            description: "Теги",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/TagResource")
        ),
        new OA\Property(
            property: "reviews",
            description: "Отзывы",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/ProductReviewResource")
        ),
        new OA\Property(property: "count_reviews", description: "Количество отзывов", type: "integer", example: 3),
        new OA\Property(property: "average_rating", description: "Средний рейтинг", type: "float", example: 4.67),
    ]
)]
class ShowProductResource extends ProductResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $group = $this->getGroup();
        $activeProductReviews = $this->getActiveProductReviews();
        return array_merge(parent::toArray($request), [
            'category'        => new CategoryResource($this->getCategory()),
            'product_images'  => ProductImageResource::collection($this->getProductImages()),
            'group_products'  => $group ? ProductGroupResource::collection($group->getActiveProducts()) : [],
            'tags'            => TagResource::collection($this->getTags()),
            'reviews'         => ProductReviewResource::collection($activeProductReviews),
            'count_reviews'   => count($activeProductReviews),
            'average_rating'  => $this->getAverageRating(),
        ]);
    }
}
