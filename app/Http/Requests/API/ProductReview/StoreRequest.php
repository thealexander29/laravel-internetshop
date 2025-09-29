<?php

namespace App\Http\Requests\API\ProductReview;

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
            'product_review_id' => 'nullable|integer',
            'product_id'        => 'required|integer|exists:products,id',
            'user_name'         => 'required|string',
            'rating'            => 'required|integer|between:1,5',
            'title'             => 'required|string',
            'review'            => 'required|string',
        ];
    }
}
