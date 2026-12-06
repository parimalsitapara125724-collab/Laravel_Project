<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Http\Requests\CampRegistrationRequest;
use App\Models\Camp;
use App\Models\CampRegistration;
use App\Models\ActivityLog;
use App\Services\CampFinder;
use App\Services\CampRegistrationService;
use App\Services\RegistrationException;
use Illuminate\Http\Request;

/** Camp finder (with the map) and camp registrations for the logged-in donor. */
class CampController extends Controller
{
    public function index(Request $request, CampFinder $finder)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'lat' => ['nullable', 'numeric', 'between:-90,90', 'required_with:lng'],
            'lng' => ['nullable', 'numeric', 'between:-180,180', 'required_with:lat'],
            'radius' => ['nullable', 'integer', 'min:1', 'max:500'],
        ]);

        $donor = $request->user()->donor;

        return view('donor.camps', $finder->search($filters, $donor) + ['filters' => $filters, 'donor' => $donor]);
    }

    public function registrations(Request $request)
    {
        $donor = $request->user()->donor;

        $all = CampRegistration::where('donor_id', $donor->id)->with('camp')->latest('registered_at')->get();

        $upcoming = $all->filter(fn ($r) => $r->is_active && $r->camp->status === 'Upcoming' && $r->camp->camp_date->gte(today()))
            ->sortBy(fn ($r) => $r->camp->camp_date)->values();
        $past = $all->reject(fn ($r) => $upcoming->contains('id', $r->id))->values();

        return view('donor.registrations', compact('donor', 'upcoming', 'past'));
    }

    public function register(CampRegistrationRequest $request, Camp $camp, CampRegistrationService $service)
    {
        $donor = $request->user()->donor;

        try {
            $registration = $service->register($donor, $camp, $request->input('appointment_time'), $request->input('notes'));
        } catch (RegistrationException $e) {
            return back()->with('error', $e->getMessage());
        }

        ActivityLog::record('registered', $camp, $donor->donor_code . ' registered for ' . $camp->camp_code . ' ' . $camp->camp_name, null, $donor->full_name);

        return redirect()->route('donor.registrations')->with('success',
            'You are registered for "' . $camp->camp_name . '" on ' . $camp->camp_date->format('d M Y')
            . ($registration->appointment_label ? ' at ' . $registration->appointment_label : '') . '. Reference ' . $registration->registration_code . '.');
    }

    public function cancel(Request $request, CampRegistration $registration, CampRegistrationService $service)
    {
        // A donor can only cancel their own registration.
        abort_unless($registration->donor_id === $request->user()->donor->id, 404);

        try {
            $service->cancel($registration->load('camp'));
        } catch (RegistrationException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Your registration for "' . $registration->camp->camp_name . '" was cancelled.');
    }
}
