<?php

namespace App\Http\Requests\API\Product;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ProductTabsRequest",
    title: "Фильтрация табов продуктов",
    required: ["types"],
    properties: [
        new OA\Property(
            property: "tabs",
            description: "Табы",
            type: "array",
            items: new OA\Items(type: "string"),
            example: [
                "new",
                "hit",
                "sale",
            ]
        ),
    ]
)]
class TabsRequest extends FormRequest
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
            'tabs' => 'required|array',
        ];
    }
}
