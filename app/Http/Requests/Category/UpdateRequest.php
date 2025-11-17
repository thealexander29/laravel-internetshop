<?php

namespace App\Http\Requests\Category;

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
            'title'               => 'required|string',
            'code'                => 'nullable|string',
            'preview_image'       => 'nullable',
            'preview_image_clear' => 'nullable|integer',
            'active'              => 'nullable|integer',
            'parent_id'           => 'nullable|integer',
        ];
    }
}
