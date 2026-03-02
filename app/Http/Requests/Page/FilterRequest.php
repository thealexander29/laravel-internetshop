<?php

namespace App\Http\Requests\Page;

use App\Http\Requests\EntityFilterRequest;

class FilterRequest extends EntityFilterRequest
{
    protected $redirect = '/admin/pages';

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
        return array_merge(parent::rules(), [
            'id'         => 'nullable|integer',
            'title'      => 'nullable|string',
            'code'       => 'nullable|string',
            'parents'    => 'nullable|array',
            'created_at' => 'nullable|array',
            'updated_at' => 'nullable|array',
        ]);
    }
}
