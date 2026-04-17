<?php

namespace App\Http\Resources\Subscription;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "SubscriptionResource",
    title: "Подписка",
    description: "Ресурс подписки",
    required: ["id", "email", "code", "type", "title"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 1),
        new OA\Property(property: "email", description: "Email", type: "string", example: "test@test.com"),
        new OA\Property(property: "code", description: "Код", type: "string", example: "code_subscription_value"),
        new OA\Property(property: "type", description: "Тип", type: "string", example: "news"),
        new OA\Property(property: "title", description: "Заголовок", type: "string", example: "Подписка на новости"),
    ]
)]
class SubscriptionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'    => $this->id,
            'email' => $this->email,
            'code'  => $this->code,
            'type'  => $this->type,
            'title' => $this->title,
        ];
    }
}
