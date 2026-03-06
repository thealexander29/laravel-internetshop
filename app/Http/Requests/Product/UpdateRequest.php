<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'title'                => 'required|string',
            'description'          => 'required|string',
            'content'              => 'required|string',
            'sku'                  => [
                'required',
                'string',
                Rule::unique('products')->ignore($this->product_id),
            ],
            'preview_image'        => 'nullable|file',
            'preview_image_clear'  => 'nullable|boolean',
            'price'                => 'nullable|integer',
            'old_price'            => 'nullable|integer',
            'count'                => 'nullable|integer',
            'new'                  => 'nullable|boolean',
            'hit'                  => 'nullable|boolean',
            'active'               => 'nullable|boolean',
            'sort'                 => 'nullable|integer',
            'category_id'          => 'nullable|integer|exists:categories,id',
            'tag_ids'              => 'nullable|array|exists:tags,id',
            'color_ids'            => 'nullable|array|exists:colors,id',
            'group_id'             => 'nullable|integer|exists:groups,id',
            'product_images'       => 'nullable|array',
            'product_images_clear' => 'nullable|array',
        ];
    }
}
