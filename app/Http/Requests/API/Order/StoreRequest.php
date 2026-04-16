<?php

namespace App\Http\Requests\API\Order;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "OrderStoreRequest",
    title: "Параметры заказа",
    required: ["cart", "shipping_id", "payment_id", "contact_name", "contact_email"],
    properties: [
        new OA\Property(
            property: "cart",
            description: "Продукты в корзине",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/CartItemRequest")
        ),
        new OA\Property(property: "shipping_id", description: "ID способа доставки", type: "integer", example: 1),
        new OA\Property(property: "payment_id", description: "ID способа оплаты", type: "integer", example: 1),
        new OA\Property(
            property: "contact_name",
            description: "Имя покупателя",
            type: "string",
            example: "Иван"
        ),
        new OA\Property(
            property: "contact_surname",
            description: "Фамилия покупателя",
            type: "string",
            example: "Иванов"
        ),
        new OA\Property(
            property: "contact_patronymic",
            description: "Отчество покупателя",
            type: "string",
            example: "Иванович"
        ),
        new OA\Property(
            property: "contact_email",
            description: "Email покупателя",
            type: "string",
            example: "test@test.com"
        ),
        new OA\Property(
            property: "contact_address",
            description: "Контактный адрес",
            type: "string",
            example: "Арбат, 1"
        ),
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
            'cart'               => 'required|array',
            'shipping_id'        => 'required|integer|exists:shippings,id',
            'payment_id'         => 'required|integer|exists:payments,id',
            'contact_name'       => 'required|string',
            'contact_surname'    => 'nullable|string',
            'contact_patronymic' => 'nullable|string',
            'contact_email'      => 'required|string|email',
            'contact_address'    => 'nullable|string',
        ];
    }
}
