<?php

namespace App\Http\Requests\API\Auth\Password;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "AuthPasswordUpdateRequest",
    title: "Параметры сброса пароля",
    required: ["token", "email", "password", "password_confirmation"],
    properties: [
        new OA\Property(property: "token", description: "Токен сброса пароля", type: "string"),
        new OA\Property(property: "email", description: "Email", type: "string"),
        new OA\Property(property: "password", description: "Новый пароль", type: "string"),
        new OA\Property(property: "password_confirmation", description: "Подтверждение пароля", type: "string"),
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
            'token'    => 'required|string',
            'email'    => 'required|string|email',
            'password' => 'required|string|min:8|confirmed',
        ];
    }
}
