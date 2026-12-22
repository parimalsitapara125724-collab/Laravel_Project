<?php

namespace App\Http\Requests;

use App\Models\Donation;
use App\Models\Donor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        $donation = $this->route('donation'); // null when creating

        return [
            'donor_id' => ['required', 'integer', Rule::exists('donors', 'id')->where('approval_status', 'approved')],
            'camp_id' => ['required', 'integer', 'exists:camps,id'],
            'donation_date' => [
                'required', 'date', 'before_or_equal:today',
                // one record per donor per day
                Rule::unique('donations')
                    ->where(fn ($q) => $q->where('donor_id', $this->input('donor_id')))
                    ->ignore($donation),
            ],
            'blood_group' => ['required', Rule::in(Donor::BLOOD_GROUPS)],
            'units_collected' => ['required', 'integer', 'min:1', 'max:2'],
            'screening_status' => ['required', Rule::in(array_keys(Donation::SCREENING_STATUSES))],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ];
    }

    // Extra check: the blood group on the record must match the donor's registered group.
    // (withValidator works on Laravel 10 and newer.)
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $donor = Donor::find($this->input('donor_id'));

            if ($donor && $this->filled('blood_group') && $donor->blood_group !== $this->input('blood_group')) {
                $validator->errors()->add(
                    'blood_group',
                    'Blood group does not match the donor\'s registered group (' . $donor->blood_group . ').'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'donor_id.required' => 'Please select a donor.',
            'donor_id.exists' => 'The selected donor does not exist or has not been approved yet.',
            'camp_id.required' => 'Please select a donation camp.',
            'camp_id.exists' => 'The selected camp does not exist.',
            'donation_date.before_or_equal' => 'Donation date cannot be in the future.',
            'donation_date.unique' => 'A donation is already recorded for this donor on this date.',
            'units_collected.min' => 'Units collected must be a positive number (at least 1).',
            'units_collected.max' => 'Units collected cannot be more than 2 for a single donation.',
            'screening_status.in' => 'Please select a valid screening status.',
        ];
    }
}
