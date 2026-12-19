<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Models\EmergencyAlertResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Emergency blood requests sent to the logged-in donor, and the donor's answer. */
class AlertController extends Controller
{
    public function index(Request $request)
    {
        $donor = $request->user()->donor;

        $responses = EmergencyAlertResponse::where('donor_id', $donor->id)->with('alert')->latest('notified_at')->latest('id')->get();

        return view('donor.alerts', [
            'donor' => $donor,
            'active' => $responses->filter(fn ($r) => $r->alert->is_active)->values(),
            'closed' => $responses->reject(fn ($r) => $r->alert->is_active)->values(),
            'status' => $donor->eligibilityStatus(),
            'nextDate' => $donor->nextGuidelineDate(),
        ]);
    }

    public function respond(Request $request, EmergencyAlertResponse $response)
    {
        $donor = $request->user()->donor;

        // A donor can only answer an alert that was sent to them.
        abort_unless($response->donor_id === $donor->id, 404);

        $data = $request->validate([
            'response' => ['required', Rule::in(['accepted', 'declined'])],
            'message' => ['nullable', 'string', 'max:255'],
        ], ['response.required' => 'Please choose whether you can donate.']);

        $alert = $response->alert;

        if (! $alert->is_active) {
            return back()->with('error', 'This request is already closed (' . $alert->status . ').');
        }

        // Saying "I can donate" is only allowed when the donor is eligible by the usual guidelines.
        if ($data['response'] === 'accepted') {
            $status = $donor->eligibilityStatus();
            if ($status !== 'eligible') {
                $reason = match ($status) {
                    'waiting' => 'The usual gap since your last donation ends on ' . $donor->nextGuidelineDate()?->format('d M Y') . '.',
                    'deferred' => 'Your latest screening result is a deferral; please speak to the medical staff.',
                    default => 'Your donor registration is not approved.',
                };

                return back()->with('error', 'You cannot confirm this donation right now. ' . $reason . ' You can still decline or contact the hospital.');
            }
        }

        $response->forceFill([
            'response' => $data['response'],
            'message' => $data['message'] ?? null,
            'responded_at' => now(),
        ])->save();

        $alert->syncStatusFromResponses();

        return back()->with('success', $data['response'] === 'accepted'
            ? 'Thank you! The hospital contact is shown below. Please call them and carry a photo ID.'
            : 'Your answer was saved. Thank you for replying.');
    }
}
