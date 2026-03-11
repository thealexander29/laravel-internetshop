<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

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
            'shipping_id'     => 'required|integer|exists:shippings,id',
            'payment_id'      => 'required|integer|exists:payments,id',
            'contact_address' => 'nullable|string',
        ];
    }

    public function validated($key = null, $default = null): array
    {
        return $this->setEmptyValues(parent::validated());
    }

    private function setEmptyValues(array $data): array
    {
        foreach ($data as $key => $value) {
            if ($value === null) {
                $data[$key] = '';
            }
        }
        return $data;
    }
}
