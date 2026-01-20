<?php

namespace App\Http\Resources\User;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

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
            'subscriptions'      => $this->subscriptions,
            'subscription_types' => Subscription::getTypes(),
        ];
    }
}
