<?php

namespace App\Http\Requests\API\Subscription;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "SubscriptionSubscribeRequest",
    title: "Параметры подписки",
    required: ["email", "type"],
    properties: [
        new OA\Property(property: "email", description: "Email", type: "string", example: "test@test.com"),
        new OA\Property(property: "type", description: "Тип", type: "string", example: "news"),
    ]
)]
class SubscribeRequest extends FormRequest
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
            'email' => 'required|string|email',
            'type'  => 'required|string',
        ];
    }
}
