<?php

namespace App\Http\Requests\Product;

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
            'title'          => 'required|string',
            'description'    => 'required|string',
            'content'        => 'required|string',
            'sku'            => 'nullable',
            'preview_image'  => 'nullable',
            'price'          => 'nullable',
            'old_price'      => 'nullable',
            'count'          => 'nullable',
            'new'            => 'nullable',
            'hit'            => 'nullable',
            'active'         => 'nullable',
            'category_id'    => 'nullable',
            'tags'           => 'nullable|array',
            'colors'         => 'nullable|array',
            'group_id'       => 'nullable',
            'product_images' => 'nullable|array',
        ];
    }
}
