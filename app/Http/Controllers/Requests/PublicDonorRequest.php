<?php

namespace App\Http\Requests;

/**
 * Public self-registration. Same rules as the admin form, plus consent and a hidden
 * "honeypot" field that real people never fill in (bots do).
 */
class PublicDonorRequest extends DonorRequest
{
    public function authorize(): bool
    {
        return true; // anyone may register; the record is created as 'pending'
    }

    public function rules(): array
    {
        $rules = parent::rules();

        // No "already registered" validation errors on a public page: they would tell any stranger
        // whether a person is a blood donor. Duplicates are handled quietly in PublicDonorController
        // (and the database unique indexes remain as the last safety net).
        $rules['email'] = ['required', 'email', 'max:255'];
        $rules['phone'] = ['required', 'regex:/^[6-9][0-9]{9}$/'];

        return $rules + [
            'consent' => ['accepted'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + [
            'consent.accepted' => 'Please tick the box to confirm your details are correct and that we may contact you.',
            'website.max' => 'Invalid submission.',
        ];
    }
}
