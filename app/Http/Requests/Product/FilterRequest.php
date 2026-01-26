<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class FilterRequest extends FormRequest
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
            'page'       => 'nullable|integer',
            'per_page'   => 'nullable|integer',
            'sort'       => 'nullable|string',
            'order'      => 'nullable|string',
            'id'         => 'nullable|integer',
            'keyword'    => 'nullable|string',
            'prices'     => 'nullable|array',
            'counts'     => 'nullable|array',
            'new'        => 'nullable|boolean',
            'hit'        => 'nullable|boolean',
            'active'     => 'nullable|boolean',
            'categories' => 'nullable|array',
            'tags'       => 'nullable|array',
            'colors'     => 'nullable|array',
            'groups'     => 'nullable|array',
        ];
    }
}
