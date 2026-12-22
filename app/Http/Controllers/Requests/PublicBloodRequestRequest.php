<?php

namespace App\Http\Requests;

/**
 * Public blood request form. Same rules as the admin form, plus consent and a hidden honeypot field.
 * The request is saved as Pending: it asks for blood, it does not promise it.
 */
class PublicBloodRequestRequest extends BloodRequestRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return parent::rules() + [
            'consent' => ['accepted'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + [
            'consent.accepted' => 'Please tick the box to confirm that the details are correct and that we may contact you.',
            'website.max' => 'Invalid submission.',
        ];
    }
}
