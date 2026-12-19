<?php

namespace App\Http\Controllers;

use App\Http\Requests\PublicDonorRequest;
use App\Models\Donor;
use App\Services\Notifier;

class PublicDonorController extends Controller
{
    public function create()
    {
        return view('public.register');
    }

    public function store(PublicDonorRequest $request)
    {
        $data = collect($request->validated())->except(['consent', 'website'])->all();

        // Same answer whether or not this email/phone is already registered, so this public page
        // can never be used to find out who is (or is not) a donor.
        $alreadyKnown = Donor::where('email', $data['email'])->orWhere('phone', $data['phone'])->exists();

        if (! $alreadyKnown) {
            // Never 'approved' from a public form: an administrator must approve it first.
            $donor = new Donor($data);
            $donor->forceFill(['approval_status' => 'pending'])->save();

            Notifier::donorRegistered($donor); // thank-you to the donor + alert to the admin
        }

        return redirect()->route('public.donor.register')
            ->with('success', 'Thank you! Your registration was received and will be visible to our team after approval. If you registered before, we already have your details.');
    }
}
