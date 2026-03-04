<?php

namespace App\Http\Requests\Category;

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
            'title'                  => 'required|string',
            'code'                   => [
                'required',
                'string',
                Rule::unique('categories')->ignore($this->category_id),
            ],
            'preview_image'          => 'nullable|file',
            'preview_image_clear'    => 'nullable|integer',
            'background_image'       => 'nullable|file',
            'background_image_clear' => 'nullable|integer',
            'active'                 => 'nullable|integer',
            'sort'                   => 'nullable|integer',
            'parent_id'              => 'nullable|integer|exists:categories,id',
        ];
    }
}
