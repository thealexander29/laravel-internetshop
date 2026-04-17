<?php

namespace App\Http\Requests\API\User;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "UserUpdatePasswordRequest",
    title: "Параметры пароля пользователя",
    required: ["password", "password_confirmation", "old_password"],
    properties: [
        new OA\Property(property: "password", description: "Пароль", type: "string"),
        new OA\Property(property: "password_confirmation", description: "Подтверждение пароля", type: "string"),
        new OA\Property(property: "old_password", description: "Текущий пароль", type: "string"),
    ]
)]
class UpdatePasswordRequest extends FormRequest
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
            'password'     => 'required|string|min:8|confirmed',
            'old_password' => 'required|string',
        ];
    }
}
