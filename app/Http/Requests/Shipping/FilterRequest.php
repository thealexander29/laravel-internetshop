<?php

namespace App\Http\Requests\Shipping;

use App\Http\Requests\EntityFilterRequest;

class FilterRequest extends EntityFilterRequest
{
    protected $redirect = '/admin/shippings';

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
