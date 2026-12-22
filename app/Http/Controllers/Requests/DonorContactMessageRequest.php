<?php

namespace App\Http\Requests;

use App\Models\Donor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** "Contact donor" form on the matching page (hospital or staff asks a donor to call back). */
class DonorContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'sender_name' => ['required', 'string', 'min:3', 'max:100'],
            'sender_phone' => ['required', 'regex:/^[6-9][0-9]{9}$/'],
            'message' => ['required', 'string', 'min:10', 'max:500'],
            'blood_group' => ['nullable', Rule::in(Donor::BLOOD_GROUPS)],
        ];
    }

    public function messages(): array
    {
        return [
            'sender_phone.regex' => 'Enter a valid 10-digit Indian mobile number (starting with 6, 7, 8 or 9).',
            'message.min' => 'Please write a message of at least 10 characters.',
        ];
    }
}
