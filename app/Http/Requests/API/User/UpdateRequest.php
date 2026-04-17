<?php

namespace App\Http\Requests\API\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "UserUpdateRequest",
    title: "Параметры пользователя",
    required: ["name", "email"],
    properties: [
        new OA\Property(property: "name", description: "Имя", type: "string", example: "Иван"),
        new OA\Property(property: "surname", description: "Фамилия", type: "string", example: "Иванов"),
        new OA\Property(property: "patronymic", description: "Отчество", type: "string", example: "Иванович"),
        new OA\Property(property: "email", description: "Email", type: "string", example: "test@test.com"),
        new OA\Property(property: "age", description: "Возраст", type: "integer", example: 20),
        new OA\Property(property: "gender", description: "Пол", type: "integer", example: 2),
        new OA\Property(property: "address", description: "Контактный адрес", type: "string",example: "Арбат, 1"),
    ]
)]
class UpdateRequest extends FormRequest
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
            'name'         => 'required|string',
            'surname'      => 'nullable|string',
            'patronymic'   => 'nullable|string',
            'email'        => [
                'required',
                'string',
                'email',
                Rule::unique('users')->ignore(auth()->user()->id),
            ],
            'age'          => 'nullable|integer',
            'gender'       => 'nullable|integer',
            'address'      => 'nullable|string',
        ];
    }
}
