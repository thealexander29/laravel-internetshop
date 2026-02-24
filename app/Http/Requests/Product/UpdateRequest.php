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
            'preview_image_clear'  => 'nullable|integer',
            'price'                => 'nullable|integer',
            'old_price'            => 'nullable|integer',
            'count'                => 'nullable|integer',
            'new'                  => 'nullable|integer',
            'hit'                  => 'nullable|integer',
            'active'               => 'nullable|integer',
            'sort'                 => 'nullable|integer',
            'category_id'          => 'nullable|integer',
            'tag_ids'              => 'nullable|array',
            'color_ids'            => 'nullable|array',
            'group_id'             => 'nullable|integer',
            'product_images'       => 'nullable|array',
            'product_images_clear' => 'nullable|array',
        ];
    }
}
