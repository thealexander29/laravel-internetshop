<?php

namespace App\Http\Requests\API\Wishlist;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "WishlistIndexRequest",
    title: "Параметры списка избранного",
    required: ["wishlist"],
    properties: [
        new OA\Property(
            property: "wishlist",
            description: "Продукты в избранном",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/WishlistItemRequest")
        ),
    ]
)]
#[OA\Schema(
    schema: "WishlistItemRequest",
    title: "Продукт в избранном",
    properties: [
        new OA\Property(property: "id", description: "ID продукта", type: "integer", example: 8),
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
            'wishlist' => 'required|array',
        ];
    }
}
