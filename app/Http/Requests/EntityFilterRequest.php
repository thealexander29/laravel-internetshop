<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EntityFilterRequest extends FormRequest
{
    protected $redirect = '/admin';

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'page'     => 'nullable|integer',
            'per_page' => 'nullable|integer',
            'sort'     => 'nullable|string',
            'order'    => 'nullable|string',
        ];
    }
}
