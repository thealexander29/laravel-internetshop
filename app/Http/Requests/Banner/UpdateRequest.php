<?php

namespace App\Http\Requests\Banner;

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
            'title'       => 'required|string',
            'image'       => 'nullable',
            'content'     => 'nullable|string',
            'button_text' => 'nullable|string',
            'button_url'  => 'nullable|string',
            'product_id'  => 'nullable',
            'category_id' => 'nullable',
            'type'        => 'nullable',
            'active'      => 'nullable|integer',
            'sort'        => 'nullable|integer',
        ];
    }
}
