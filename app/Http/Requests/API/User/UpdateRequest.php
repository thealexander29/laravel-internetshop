<?php

namespace App\Http\Requests\API\User;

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
            'name'         => 'required|string',
            'email'        => [
                'required',
                'email',
                Rule::unique('users')->ignore(auth()->user()->id),
            ],
            'password'     => 'nullable|string|confirmed',
            'old_password' => 'nullable|string',
            'surname'      => 'nullable|string',
            'patronymic'   => 'nullable|string',
            'age'          => 'nullable|integer',
            'address'      => 'nullable|string',
            'gender'       => 'nullable|integer',
        ];
    }
}
