<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Map and capacity details of a camp (used by the Camp Locations page). */
class CampLocationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'city' => ['nullable', 'string', 'max:80'],
            'area' => ['nullable', 'string', 'max:100'],
            'pin_code' => ['nullable', 'regex:/^[1-9][0-9]{5}$/'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'capacity' => ['required', 'integer', 'min:1', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'pin_code.regex' => 'Enter a valid 6-digit PIN code.',
            'latitude.required_with' => 'Enter both latitude and longitude, or leave both empty.',
            'longitude.required_with' => 'Enter both latitude and longitude, or leave both empty.',
            'capacity.min' => 'A camp must have room for at least 1 donor.',
        ];
    }
}
