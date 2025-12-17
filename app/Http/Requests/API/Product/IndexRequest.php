<?php

namespace App\Http\Requests\API\Product;

use Illuminate\Foundation\Http\FormRequest;

class IndexRequest extends FormRequest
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
            'keyword'    => 'nullable|string',
            'categories' => 'nullable|array',
            'colors'     => 'nullable|array',
            'tags'       => 'nullable|array',
            'prices'     => 'nullable|array',
            'new'        => 'nullable|boolean',
            'hit'        => 'nullable|boolean',
            'sale'       => 'nullable|boolean',
            'available'  => 'nullable|boolean',
            'sort'       => 'nullable|string',
            'page'       => 'nullable|integer',
            'page_size'  => 'nullable|integer',
        ];
    }
}
