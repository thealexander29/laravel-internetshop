<?php

namespace App\Http\Requests\Page;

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
            'title'                  => 'required|string',
            'code'                   => 'required|string',
            'background_image'       => 'nullable|file',
            'background_image_clear' => 'nullable|boolean',
            'parent_id'              => 'nullable|integer|exists:pages,id',
            'content'                => 'nullable|string',
        ];
    }
}
