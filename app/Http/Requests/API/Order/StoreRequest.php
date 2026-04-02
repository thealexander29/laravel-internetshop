<?php

namespace App\Http\Requests\API\Order;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
            'cart'               => 'required|array',
            'shipping_id'        => 'required|integer|exists:shippings,id',
            'payment_id'         => 'required|integer|exists:payments,id',
            'contact_name'       => 'required|string',
            'contact_surname'    => 'nullable|string',
            'contact_patronymic' => 'nullable|string',
            'contact_email'      => 'required|string|email',
            'contact_address'    => 'nullable|string',
        ];
    }
}
