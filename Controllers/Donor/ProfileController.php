<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Http\Requests\DonorProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

/** Profile, password and notification preferences of the logged-in donor. */
class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('donor.profile', ['donor' => $request->user()->donor]);
    }

    public function update(DonorProfileRequest $request)
    {
        $donor = $request->user()->donor;
        $data = $request->validated();

        foreach (['area', 'pin_code', 'latitude', 'longitude'] as $field) {
            $data[$field] = ($data[$field] ?? '') === '' ? null : $data[$field];
        }

        $donor->update($data);

        // Keep the login name in step with the donor name.
        $request->user()->forceFill(['name' => $donor->full_name])->save();

        return redirect()->route('donor.profile')->with('success', 'Your details were updated.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers(), 'different:current_password'],
        ], [
            'current_password.current_password' => 'The current password is not correct.',
            'password.confirmed' => 'The two new passwords do not match.',
            'password.different' => 'The new password must be different from the current one.',
        ]);

        $request->user()->update(['password' => $data['password']]); // hashed by the cast

        return redirect()->route('donor.profile')->with('success', 'Your password was changed.');
    }

    public function preferences(Request $request)
    {
        return view('donor.preferences', ['donor' => $request->user()->donor]);
    }

    public function updatePreferences(Request $request)
    {
        $request->validate([
            'share_contact' => ['sometimes', 'boolean'],
            'notify_emergency' => ['sometimes', 'boolean'],
            'notify_camps' => ['sometimes', 'boolean'],
            'show_on_leaderboard' => ['sometimes', 'boolean'],
        ]);

        // An unticked checkbox is not sent by the browser, so every switch is read with boolean().
        $request->user()->donor->update([
            'share_contact' => $request->boolean('share_contact'),
            'notify_emergency' => $request->boolean('notify_emergency'),
            'notify_camps' => $request->boolean('notify_camps'),
            'show_on_leaderboard' => $request->boolean('show_on_leaderboard'),
        ]);

        return redirect()->route('donor.preferences')->with('success', 'Your preferences were saved.');
    }
}
