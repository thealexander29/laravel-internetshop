<?php

namespace App\Http\Requests\API\Product;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ProductIndexRequest",
    title: "Фильтрация списка продуктов",
    properties: [
        new OA\Property(property: "keyword", description: "Поиск", type: "string", example: "Синие"),
        new OA\Property(
            property: "categories",
            description: "Категории",
            type: "array",
            items: new OA\Items(type: "int"),
            example: [1, 2]
        ),
        new OA\Property(
            property: "colors",
            description: "Цвета",
            type: "array",
            items: new OA\Items(type: "int"),
            example: [1, 2]
        ),
        new OA\Property(
            property: "tags",
            description: "Теги",
            type: "array",
            items: new OA\Items(type: "int"),
            example: [1, 2]
        ),
        new OA\Property(
            property: "prices",
            description: "Диапазон цен",
            type: "array",
            items: new OA\Items(type: "int"),
            example: [100, 1000]
        ),
        new OA\Property(property: "new", description: "Новинка", type: "boolean", example: 1),
        new OA\Property(property: "hit", description: "Хит", type: "boolean", example: 1),
        new OA\Property(property: "sale", description: "Со скидкой", type: "boolean", example: 1),
        new OA\Property(property: "available", description: "В наличии", type: "boolean", example: 1),
        new OA\Property(property: "sort", description: "Сортировка", type: "string", example: "price-asc"),
        new OA\Property(property: "page", description: "Страница", type: "integer", example: 2),
        new OA\Property(property: "page_size", description: "Размер страницы", type: "integer", example: 10),
    ]
)]
class IndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'keyword'    => 'nullable|string',
            'categories' => 'nullable|array',
            'colors'     => 'nullable|array',
            'tags'       => 'nullable|array',
            'prices'     => 'nullable|array',
            'new'        => 'nullable|boolean',
            'hit'        => 'nullable|boolean',
            'sale'       => 'nullable|boolean',
            'available'  => 'nullable|boolean',
            'sort'       => 'nullable|string',
            'page'       => 'nullable|integer',
            'page_size'  => 'nullable|integer',
        ];
    }
}
