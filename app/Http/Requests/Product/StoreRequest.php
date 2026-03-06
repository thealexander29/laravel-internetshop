<?php

namespace App\Http\Requests\Product;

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
            'title'          => 'required|string',
            'description'    => 'required|string',
            'content'        => 'required|string',
            'sku'            => 'required|string|unique:products,sku',
            'preview_image'  => 'nullable|file',
            'price'          => 'nullable|integer',
            'old_price'      => 'nullable|integer',
            'count'          => 'nullable|integer',
            'new'            => 'nullable|boolean',
            'hit'            => 'nullable|boolean',
            'active'         => 'nullable|boolean',
            'sort'           => 'nullable|integer',
            'category_id'    => 'nullable|integer|exists:categories,id',
            'tag_ids'        => 'nullable|array|exists:tags,id',
            'color_ids'      => 'nullable|array|exists:colors,id',
            'group_id'       => 'nullable|integer|exists:groups,id',
            'product_images' => 'nullable|array',
        ];
    }
}
