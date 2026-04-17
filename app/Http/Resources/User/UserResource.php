<?php

namespace App\Http\Resources\User;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "UserResource",
    title: "Пользователь",
    description: "Ресурс пользователя",
    required: ["id", "name", "email"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 1),
        new OA\Property(property: "name", description: "Имя", type: "string", example: "Иван"),
        new OA\Property(property: "surname", description: "Фамилия", type: "string", example: "Иванов"),
        new OA\Property(property: "patronymic", description: "Отчество", type: "string", example: "Иванович"),
        new OA\Property(property: "email", description: "Email", type: "string", example: "test@test.com"),
        new OA\Property(property: "age", description: "Возраст", type: "integer", example: 30),
        new OA\Property(property: "gender", description: "Пол", type: "integer", example: 1),
        new OA\Property(property: "genderTitle", description: "Пол для отображения", type: "string", example: "Мужской"),
        new OA\Property(property: "address", description: "Адрес", type: "string", example: "Арбат, 1"),
        new OA\Property(property: "balance", description: "Баланс", type: "integer", example: 100),
        new OA\Property(
            property: "genders",
            description: "Варианты пола",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/UserGenderResource")
        ),
        new OA\Property(
            property: "subscriptions",
            description: "Подписки",
            properties: [
                new OA\Property(property: "news", type: "string", example: "code_subscription_news"),
                new OA\Property(property: "products", type: "string", example: "code_subscription_products"),
            ],
            type: "object"
        ),
        new OA\Property(
            property: "subscription_types",
            description: "Типы подписок",
            properties: [
                new OA\Property(property: "news", type: "string", example: "Подписка на новости"),
                new OA\Property(property: "products", type: "string", example: "Подписка на продукты"),
            ],
            type: "object"
        ),
    ]
)]
class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'name'               => $this->name,
            'surname'            => $this->surname,
            'patronymic'         => $this->patronymic,
            'email'              => $this->email,
            'age'                => $this->age,
            'gender'             => $this->gender,
            'genderTitle'        => $this->genderTitle,
            'address'            => $this->address,
            'balance'            => $this->balance,
            'genders'            => UserGenderResource::collection(User::getGendersCollection()),
            'subscriptions'      => $this->getSubscriptions(),
            'subscription_types' => $this->getSubscriptionTypes(),
        ];
    }
}
