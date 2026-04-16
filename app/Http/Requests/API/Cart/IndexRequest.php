<?php

namespace App\Http\Requests\API\Cart;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "CartIndexRequest",
    title: "Параметры корзины",
    required: ["cart"],
    properties: [
        new OA\Property(
            property: "cart",
            description: "Продукты в корзине",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/CartItemRequest")
        ),
        new OA\Property(property: "shipping_id", description: "ID способа доставки", type: "integer", example: 1),
        new OA\Property(property: "payment_id", description: "ID способа оплаты", type: "integer", example: 1),
    ]
)]
#[OA\Schema(
    schema: "CartItemRequest",
    title: "Продукт в корзине",
    properties: [
        new OA\Property(property: "id", description: "ID продукта", type: "integer", example: 8),
        new OA\Property(property: "qty", description: "Количество продукта", type: "integer", example: 2),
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
            'cart'        => 'required|array',
            'shipping_id' => 'nullable|integer|exists:shippings,id',
            'payment_id'  => 'nullable|integer|exists:payments,id',
        ];
    }
}
