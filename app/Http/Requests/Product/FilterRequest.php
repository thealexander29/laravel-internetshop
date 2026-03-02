<?php

namespace App\Http\Requests\Product;

use App\Http\Requests\EntityFilterRequest;

class FilterRequest extends EntityFilterRequest
{
    protected $redirect = '/admin/products';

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
            'sorts'      => 'nullable|array',
            'created_at' => 'nullable|array',
            'updated_at' => 'nullable|array',
        ]);
    }
}
