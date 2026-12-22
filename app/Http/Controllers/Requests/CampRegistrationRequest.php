<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Form fields of the "Register for this camp" dialog. Business rules are checked in CampRegistrationService. */
class CampRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->donor;
    }

    public function rules(): array
    {
        return [
            'appointment_time' => ['nullable', 'date_format:H:i'],
            'notes' => ['nullable', 'string', 'max:255'],
            'health_confirmation' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'appointment_time.date_format' => 'Choose the appointment time in HH:MM format.',
            'health_confirmation.accepted' => 'Please confirm that you feel well and are ready to be screened by the medical staff.',
        ];
    }
}
