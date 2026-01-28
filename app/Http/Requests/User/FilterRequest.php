<?php

namespace App\Http\Requests\User;

use App\Http\Requests\EntityFilterRequest;

class FilterRequest extends EntityFilterRequest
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
        return array_merge(parent::rules(), [
            'id'         => 'nullable|integer',
            'name'       => 'nullable|string',
            'surname'    => 'nullable|string',
            'patronymic' => 'nullable|string',
            'email'      => 'nullable|string',
            'ages'       => 'nullable|array',
            'genders'    => 'nullable|array',
            'address'    => 'nullable|string',
            'roles'      => 'nullable|array',
            'balances'   => 'nullable|array',
            'created_at' => 'nullable|array',
            'updated_at' => 'nullable|array',
        ]);
    }
}
