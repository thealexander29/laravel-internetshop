<?php

namespace App\Http\Requests\Banner;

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
            'title'       => 'required|string',
            'image'       => 'required|file',
            'content'     => 'nullable|string',
            'button_text' => 'nullable|string',
            'button_url'  => 'nullable|string',
            'product_id'  => 'nullable|integer|exists:products,id',
            'category_id' => 'nullable|integer|exists:categories,id',
            'type'        => 'nullable|string',
            'active'      => 'nullable|boolean',
            'sort'        => 'nullable|integer',
        ];
    }
}
