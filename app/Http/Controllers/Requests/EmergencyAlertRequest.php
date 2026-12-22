<?php

namespace App\Http\Requests;

use App\Models\Donor;
use App\Models\EmergencyAlert;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmergencyAlertRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        $editing = $this->route('emergencyAlert') !== null;

        return [
            'patient_name' => ['nullable', 'string', 'max:100'],
            'hospital_name' => ['required', 'string', 'min:3', 'max:150'],
            // Blood group and place are fixed after creation: donors were already chosen from them.
            'blood_group' => [$editing ? 'prohibited' : 'required', Rule::in(Donor::BLOOD_GROUPS)],
            'units_required' => ['required', 'integer', 'min:1', 'max:20'],
            'urgency' => ['required', Rule::in(EmergencyAlert::URGENCIES)],
            'include_compatible' => ['sometimes', 'boolean'],
            'city' => [$editing ? 'prohibited' : 'required', 'string', 'max:80'],
            'area' => [$editing ? 'prohibited' : 'nullable', 'string', 'max:100'],
            'pin_code' => [$editing ? 'prohibited' : 'nullable', 'regex:/^[1-9][0-9]{5}$/'],
            'latitude' => [$editing ? 'prohibited' : 'nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => [$editing ? 'prohibited' : 'nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'contact_name' => ['required', 'string', 'max:100'],
            'contact_phone' => ['required', 'regex:/^[6-9][0-9]{9}$/'],
            'needed_by' => ['nullable', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'blood_request_id' => ['nullable', 'integer', 'exists:blood_requests,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'hospital_name.required' => 'Please enter the hospital name.',
            'blood_group.required' => 'Please select the blood group needed.',
            'units_required.min' => 'At least 1 unit must be requested.',
            'units_required.max' => 'An emergency alert can ask for at most 20 units.',
            'city.required' => 'Please enter the city where the blood is needed.',
            'pin_code.regex' => 'Enter a valid 6-digit PIN code.',
            'contact_phone.regex' => 'Enter a valid 10-digit Indian mobile number (starting with 6, 7, 8 or 9).',
            'needed_by.after_or_equal' => 'The needed-by date cannot be in the past.',
            'latitude.required_with' => 'Enter both latitude and longitude, or leave both empty.',
            'longitude.required_with' => 'Enter both latitude and longitude, or leave both empty.',
        ];
    }
}
