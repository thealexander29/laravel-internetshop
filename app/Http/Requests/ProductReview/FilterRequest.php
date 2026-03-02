<?php

namespace App\Http\Requests\ProductReview;

use App\Http\Requests\EntityFilterRequest;

class FilterRequest extends EntityFilterRequest
{
    protected $redirect = '/admin/product_reviews';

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
            'title'      => 'nullable|string',
            'ratings'    => 'nullable|array',
            'active'     => 'nullable|boolean',
            'products'   => 'nullable|array',
            'user_id'    => 'nullable|integer',
            'user_name'  => 'nullable|string',
            'created_at' => 'nullable|array',
            'updated_at' => 'nullable|array',
        ]);
    }
}
