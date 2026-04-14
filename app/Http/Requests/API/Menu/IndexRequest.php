<?php

namespace App\Http\Requests\API\Menu;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "MenuIndexRequest",
    title: "Фильтрация списка меню",
    required: ["types"],
    properties: [
        new OA\Property(
            property: "types",
            description: "Типы меню",
            type: "array",
            items: new OA\Items(type: "string"),
            example: [
                "catalog",
                "header",
                "footer_useful",
                "footer_information",
            ]
        ),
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
            'types' => 'required|array',
        ];
    }
}
