<?php

namespace App\Http\Requests\SubscriptionType;

use App\Http\Requests\EntityFilterRequest;

class FilterRequest extends EntityFilterRequest
{
    protected $redirect = '/admin/subscription_types';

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
        return parent::rules();
    }
}
