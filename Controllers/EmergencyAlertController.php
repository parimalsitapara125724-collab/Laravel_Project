<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmergencyAlertRequest;
use App\Models\BloodRequest;
use App\Models\Donor;
use App\Models\EmergencyAlert;
use App\Services\DonorMatcher;
use App\Services\EmergencyAlertService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class EmergencyAlertController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'status' => ['nullable', Rule::in(EmergencyAlert::STATUSES)],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $alerts = EmergencyAlert::query()
            ->withCount([
                'responses',
                'responses as accepted_count' => fn ($q) => $q->where('response', 'accepted'),
            ])
            ->search($request->input('search'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->orderByRaw("CASE WHEN status IN ('Pending','Notified','Donor Responded') THEN 0 ELSE 1 END")
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $counts = EmergencyAlert::query()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('emergency.index', compact('alerts', 'counts'));
    }

    public function create(Request $request)
    {
        // "Escalate" a pending blood request: its details pre-fill the form.
        $source = null;
        if ($request->filled('blood_request')) {
            $source = BloodRequest::open()->find($request->integer('blood_request'));
        }

        return view('emergency.create', ['source' => $source]);
    }

    public function store(EmergencyAlertRequest $request, EmergencyAlertService $service)
    {
        $data = $request->validated();
        $bloodRequestId = $data['blood_request_id'] ?? null;
        unset($data['blood_request_id']);

        $alert = new EmergencyAlert($data);
        $alert->include_compatible = $request->boolean('include_compatible');
        $alert->forceFill(['created_by' => $request->user()->id, 'blood_request_id' => $bloodRequestId])->save();

        // Find the matching donors and notify them straight away.
        $result = $service->dispatch($alert);

        $message = $result['new'] > 0
            ? "Emergency alert {$alert->alert_code} created. {$result['new']} matching donor(s) were notified on their dashboard and {$result['emailed']} by e-mail."
            : "Emergency alert {$alert->alert_code} created, but no eligible matching donor was found yet. You can try again later with “Notify new donors”.";

        return redirect()->route('emergency-alerts.show', $alert)->with($result['new'] > 0 ? 'success' : 'error', $message);
    }

    public function show(EmergencyAlert $emergencyAlert, DonorMatcher $matcher)
    {
        $emergencyAlert->load(['creator', 'bloodRequest']);

        $responses = $emergencyAlert->responses()->with('donor')->orderByRaw("CASE response WHEN 'accepted' THEN 0 WHEN 'declined' THEN 2 ELSE 1 END")->orderBy('id')->get();

        // Donors who would be notified if staff press "Notify new donors" now.
        $notifiedIds = $responses->pluck('donor_id')->all();
        $pending = $emergencyAlert->is_active
            ? $matcher->forEmergency($emergencyAlert)->reject(fn ($row) => in_array($row['donor']->id, $notifiedIds, true))
            : collect();

        return view('emergency.show', ['alert' => $emergencyAlert, 'responses' => $responses, 'pending' => $pending]);
    }

    public function edit(EmergencyAlert $emergencyAlert)
    {
        if (! $emergencyAlert->is_active) {
            return redirect()->route('emergency-alerts.show', $emergencyAlert)->with('error', 'A closed alert cannot be edited.');
        }

        return view('emergency.edit', ['alert' => $emergencyAlert]);
    }

    public function update(EmergencyAlertRequest $request, EmergencyAlert $emergencyAlert)
    {
        if (! $emergencyAlert->is_active) {
            return redirect()->route('emergency-alerts.show', $emergencyAlert)->with('error', 'A closed alert cannot be edited.');
        }

        $data = collect($request->validated())->except('blood_request_id')->all();
        $emergencyAlert->fill($data);
        $emergencyAlert->include_compatible = $request->boolean('include_compatible');
        $emergencyAlert->save();

        return redirect()->route('emergency-alerts.show', $emergencyAlert)->with('success', 'Emergency alert updated.');
    }

    // Send the alert to donors who were not notified yet (e.g. after new donors registered). Never notifies twice.
    public function notify(EmergencyAlert $emergencyAlert, EmergencyAlertService $service)
    {
        if (! $emergencyAlert->is_active) {
            return back()->with('error', 'This alert is closed, so no more donors can be notified.');
        }

        $result = $service->dispatch($emergencyAlert);

        return back()->with(
            $result['new'] > 0 ? 'success' : 'error',
            $result['new'] > 0
                ? "{$result['new']} new donor(s) notified ({$result['emailed']} by e-mail). Donors notified before were not contacted again."
                : 'No new eligible donor was found. Everyone who matches was already notified.'
        );
    }

    public function fulfil(Request $request, EmergencyAlert $emergencyAlert)
    {
        $data = $request->validate(['closing_note' => ['nullable', 'string', 'max:255']]);

        if (! $emergencyAlert->is_active) {
            return back()->with('error', 'This alert is already closed.');
        }

        $emergencyAlert->forceFill(['status' => 'Fulfilled', 'fulfilled_at' => now(), 'closing_note' => $data['closing_note'] ?? null])->save();

        return back()->with('success', 'Alert marked as Fulfilled. Donors will no longer see it as active.');
    }

    public function cancel(Request $request, EmergencyAlert $emergencyAlert)
    {
        $data = $request->validate(['closing_note' => ['nullable', 'string', 'max:255']]);

        if (! $emergencyAlert->is_active) {
            return back()->with('error', 'This alert is already closed.');
        }

        $emergencyAlert->forceFill(['status' => 'Cancelled', 'closing_note' => $data['closing_note'] ?? null])->save();

        return back()->with('success', 'Alert cancelled.');
    }

    public function destroy(EmergencyAlert $emergencyAlert)
    {
        Gate::authorize('delete-records'); // staff cannot delete

        $emergencyAlert->delete(); // responses are removed by the database (cascade)

        return redirect()->route('emergency-alerts.index')->with('success', 'Emergency alert deleted.');
    }
}
