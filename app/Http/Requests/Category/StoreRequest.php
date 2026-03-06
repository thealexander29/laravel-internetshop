<?php

namespace App\Http\Requests\Category;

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
            'title'            => 'required|string',
            'code'             => 'required|string|unique:categories,code',
            'preview_image'    => 'nullable|file',
            'background_image' => 'nullable|file',
            'active'           => 'nullable|boolean',
            'sort'             => 'nullable|integer',
            'parent_id'        => 'nullable|integer|exists:categories,id',
        ];
    }
}
