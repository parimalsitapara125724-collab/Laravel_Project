<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * A donor edits their OWN contact and location details.
 * Blood group, date of birth, gender and e-mail are medical / identity facts and can only be changed by the staff.
 */
class DonorProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->donor;
    }

    public function rules(): array
    {
        $donorId = $this->user()->donor->id;

        return [
            'full_name' => ['required', 'string', 'min:3', 'max:100', "regex:/^[\pL\s.'-]+$/u"],
            'phone' => ['required', 'regex:/^[6-9][0-9]{9}$/', Rule::unique('donors', 'phone')->ignore($donorId)],
            'city' => ['required', 'string', 'max:80'],
            'area' => ['nullable', 'string', 'max:100'],
            'pin_code' => ['nullable', 'regex:/^[1-9][0-9]{5}$/'],
            'address' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.regex' => 'The name may only contain letters, spaces, dots, hyphens and apostrophes.',
            'phone.regex' => 'Enter a valid 10-digit Indian mobile number (starting with 6, 7, 8 or 9).',
            'phone.unique' => 'Another donor already uses this mobile number.',
            'pin_code.regex' => 'Enter a valid 6-digit PIN code.',
            'latitude.required_with' => 'Enter both latitude and longitude, or leave both empty.',
            'longitude.required_with' => 'Enter both latitude and longitude, or leave both empty.',
        ];
    }
}
