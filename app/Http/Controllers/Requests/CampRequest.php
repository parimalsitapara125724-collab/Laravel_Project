<?php

namespace App\Http\Requests;

use App\Models\Camp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CampRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'camp_name' => ['required', 'string', 'min:3', 'max:150'],
            'location' => ['required', 'string', 'max:255'],
            'camp_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'organizer_name' => ['required', 'string', 'max:100'],
            'contact_number' => ['required', 'regex:/^[6-9][0-9]{9}$/'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::in(Camp::STATUSES)],
            'city' => ['nullable', 'string', 'max:80'],
            'area' => ['nullable', 'string', 'max:100'],
            'pin_code' => ['nullable', 'regex:/^[1-9][0-9]{5}$/'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'camp_name.required' => 'Please enter the camp name.',
            'end_time.after' => 'End time must be later than start time.',
            'contact_number.regex' => 'Enter a valid 10-digit Indian mobile number (starting with 6, 7, 8 or 9).',
            'pin_code.regex' => 'Enter a valid 6-digit PIN code.',
            'latitude.required_with' => 'Enter both latitude and longitude, or leave both empty.',
            'longitude.required_with' => 'Enter both latitude and longitude, or leave both empty.',
            'status.in' => 'Please select a valid camp status.',
        ];
    }
}
