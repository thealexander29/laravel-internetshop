<?php

namespace App\Http\Requests\API\ProductReview;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ProductReviewStoreRequest",
    title: "Параметры для создания или обновления отзыва на продукт",
    required: ["product_id", "user_name", "rating", "title", "review"],
    properties: [
        new OA\Property(property: "product_review_id", description: "ID отзыва на продукт", type: "integer", example: 1),
        new OA\Property(property: "product_id", description: "ID продукта", type: "integer", example: 8),
        new OA\Property(property: "user_name", description: "Имя автора", type: "string", example: "Пользователь"),
        new OA\Property(property: "rating", description: "Рейтинг", type: "integer", example: 5),
        new OA\Property(property: "title", description: "Заголовок", type: "string", example: "Отличный товар"),
        new OA\Property(property: "review", description: "Текст отзыва", type: "string", example: "Рекомендую к покупке"),
    ]
)]
class StoreRequest extends FormRequest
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
            'product_review_id' => 'nullable|integer',
            'product_id'        => 'required|integer|exists:products,id',
            'user_name'         => 'required|string',
            'rating'            => 'required|integer|between:1,5',
            'title'             => 'required|string',
            'review'            => 'required|string',
        ];
    }
}
