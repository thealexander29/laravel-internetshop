<?php

namespace App\Http\Requests\Mail;

use App\Http\Requests\EntityFilterRequest;

class FilterRequest extends EntityFilterRequest
{
    protected $redirect = '/admin/mails';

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
            'id'                 => 'nullable|integer',
            'title'              => 'nullable|string',
            'subscription_types' => 'nullable|array',
            'send_at'            => 'nullable|array',
            'sent_at'            => 'nullable|array',
            'created_at'         => 'nullable|array',
            'updated_at'         => 'nullable|array',
        ]);
    }
}
