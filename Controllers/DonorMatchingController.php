<?php

namespace App\Http\Controllers;

use App\Http\Requests\DonorContactMessageRequest;
use App\Models\ActivityLog;
use App\Models\Donor;
use App\Services\DonorMatcher;
use App\Services\Notifier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Smart Donor Matching page for hospitals and portal staff.
 * A donor's phone number is shown only when the donor allowed it; otherwise staff use the Contact button,
 * which e-mails the donor a call-back request without revealing the donor's details.
 */
class DonorMatchingController extends Controller
{
    public function index(Request $request, DonorMatcher $matcher)
    {
        $filters = $request->validate([
            'blood_group' => ['nullable', Rule::in(Donor::BLOOD_GROUPS)],
            'city' => ['nullable', 'string', 'max:80'],
            'area' => ['nullable', 'string', 'max:100'],
            'pin_code' => ['nullable', 'regex:/^[1-9][0-9]{5}$/'],
            'radius_km' => ['nullable', 'integer', 'min:1', 'max:500'],
            'include_compatible' => ['sometimes', 'boolean'],
            'include_waiting' => ['sometimes', 'boolean'],
        ], [
            'pin_code.regex' => 'Enter a valid 6-digit PIN code.',
        ]);

        $searched = $request->filled('blood_group');
        $result = null;

        if ($searched) {
            $result = $matcher->find($filters + [
                'include_compatible' => $request->boolean('include_compatible'),
                'include_waiting' => $request->boolean('include_waiting'),
                'limit' => 200,
            ]);
        }

        return view('matching.index', [
            'result' => $result,
            'searched' => $searched,
            'filters' => $filters,
            'cities' => Donor::approved()->whereNotNull('city')->distinct()->orderBy('city')->pluck('city'),
        ]);
    }

    public function contact(DonorContactMessageRequest $request, Donor $donor)
    {
        abort_unless($donor->approval_status === 'approved', 404);

        $data = $request->validated();

        $sent = Notifier::donorContactRequest($donor, $data['sender_name'], $data['sender_phone'], $data['message'], $data['blood_group'] ?? null);

        ActivityLog::record('contacted', $donor, $donor->donor_code . ' ' . $donor->full_name . ($sent ? '' : ' (mail failed)'));

        if (! $sent) {
            return back()->with('error', 'The message could not be sent. Please check the mail settings in .env and try again.');
        }

        return back()->with('success', 'Your request was e-mailed to ' . $donor->full_name . '. The donor decides whether to call you back.');
    }
}
