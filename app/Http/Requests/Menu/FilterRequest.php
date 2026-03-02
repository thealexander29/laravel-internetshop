<?php

namespace App\Http\Requests\Menu;

use App\Http\Requests\EntityFilterRequest;

class FilterRequest extends EntityFilterRequest
{
    protected $redirect = '/admin/menus';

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
            'url'        => 'nullable|string',
            'types'      => 'nullable|array',
            'parents'    => 'nullable|array',
            'active'     => 'nullable|boolean',
            'sorts'      => 'nullable|array',
            'created_at' => 'nullable|array',
            'updated_at' => 'nullable|array',
        ]);
    }
}
