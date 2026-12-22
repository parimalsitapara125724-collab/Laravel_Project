<?php

namespace App\Http\Requests;

use App\Models\DonorReward;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RewardRuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('manage-rewards');
    }

    public function rules(): array
    {
        $reward = $this->route('reward'); // null when creating

        return [
            'name' => ['required', 'string', 'min:3', 'max:60', Rule::unique('donor_rewards', 'name')->ignore($reward)],
            'description' => ['nullable', 'string', 'max:255'],
            // Verified donations needed. At least 1: a badge can never be given without a donation.
            'min_donations' => ['required', 'integer', 'min:1', 'max:100', Rule::unique('donor_rewards', 'min_donations')->ignore($reward)],
            'points' => ['required', 'integer', 'min:0', 'max:1000'],
            'tier' => ['required', Rule::in(array_keys(DonorReward::TIERS))],
            'icon' => ['required', Rule::in(array_keys(DonorReward::ICONS))],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'min_donations.min' => 'A badge needs at least 1 verified donation.',
            'min_donations.unique' => 'Another badge already uses this number of donations.',
            'name.unique' => 'A badge with this name already exists.',
        ];
    }
}
