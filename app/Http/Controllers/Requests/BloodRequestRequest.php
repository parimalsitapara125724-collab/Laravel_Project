<?php

namespace App\Http\Requests;

use App\Models\BloodRequest;
use App\Models\Donor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BloodRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'requester_type' => ['required', Rule::in(BloodRequest::TYPES)],
            'requester_name' => ['required', 'string', 'min:3', 'max:100'],
            'patient_name' => ['nullable', 'required_if:requester_type,Patient', 'string', 'max:100'],
            'hospital_name' => ['nullable', 'required_if:requester_type,Hospital', 'string', 'max:150'],
            'blood_group' => ['required', Rule::in(Donor::BLOOD_GROUPS)],
            'units_needed' => ['required', 'integer', 'between:1,20'],
            'urgency' => ['required', Rule::in(BloodRequest::URGENCIES)],
            // A new request cannot be needed "yesterday"; an old one may be edited without changing its date.
            'required_by' => ['required', 'date', $this->isMethod('POST') ? 'after_or_equal:today' : 'date'],
            'contact_phone' => ['required', 'regex:/^[6-9][0-9]{9}$/'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'city' => ['required', 'string', 'max:80'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'patient_name.required_if' => 'Please enter the patient\'s name.',
            'hospital_name.required_if' => 'Please enter the hospital name.',
            'units_needed.between' => 'Units needed must be between 1 and 20.',
            'required_by.after_or_equal' => 'The date needed cannot be in the past.',
            'contact_phone.regex' => 'Enter a valid 10-digit Indian mobile number (starting with 6, 7, 8 or 9).',
        ];
    }
}
