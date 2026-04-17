<?php

namespace App\Http\Requests\API\Auth;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "AuthRegisterRequest",
    title: "Параметры регистрации",
    required: ["name", "email", "password", "password_confirmation"],
    properties: [
        new OA\Property(property: "name", description: "Имя", type: "string"),
        new OA\Property(property: "email", description: "Email", type: "string"),
        new OA\Property(property: "password", description: "Пароль", type: "string"),
        new OA\Property(property: "password_confirmation", description: "Подтверждение пароля", type: "string"),
    ]
)]
class RegisterRequest extends FormRequest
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
            'name'     => 'required|string',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ];
    }
}
