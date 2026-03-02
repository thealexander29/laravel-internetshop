<?php

namespace App\Http\Requests\Order;

use App\Http\Requests\EntityFilterRequest;

class FilterRequest extends EntityFilterRequest
{
    protected $redirect = '/admin/orders';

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
        return array_merge(parent::rules(), [
            'id'               => 'nullable|integer',
            'user_id'          => 'nullable|integer',
            'shippings'        => 'nullable|array',
            'payments'         => 'nullable|array',
            'statuses'         => 'nullable|array',
            'payment_statuses' => 'nullable|array',
            'totals'           => 'nullable|array',
            'created_at'       => 'nullable|array',
            'updated_at'       => 'nullable|array',
        ]);
    }
}
