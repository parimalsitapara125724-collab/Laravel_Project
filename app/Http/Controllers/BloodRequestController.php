<?php

namespace App\Http\Controllers;

use App\Http\Requests\BloodRequestRequest;
use App\Models\BloodRequest;
use App\Models\Donation;
use App\Models\Donor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class BloodRequestController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(BloodRequest::STATUSES)],
            'blood_group' => ['nullable', Rule::in(Donor::BLOOD_GROUPS)],
            'urgency' => ['nullable', Rule::in(BloodRequest::URGENCIES)],
        ]);

        $requests = BloodRequest::query()
            ->search($request->input('search'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('blood_group'), fn ($q) => $q->where('blood_group', $request->input('blood_group')))
            ->when($request->filled('urgency'), fn ($q) => $q->where('urgency', $request->input('urgency')))
            // Open requests first, then the most urgent, then the soonest deadline.
            ->orderByRaw("CASE status WHEN 'Pending' THEN 0 ELSE 1 END")
            ->orderByRaw("CASE urgency WHEN 'Critical' THEN 0 WHEN 'Urgent' THEN 1 ELSE 2 END")
            ->orderBy('required_by')
            ->paginate(10)
            ->withQueryString();

        return view('blood-requests.index', [
            'requests' => $requests,
            'pendingCount' => BloodRequest::open()->count(),
        ]);
    }

    public function create()
    {
        return view('blood-requests.create');
    }

    public function store(BloodRequestRequest $request): RedirectResponse
    {
        BloodRequest::create($request->validated()); // status = Pending, source = Admin (model defaults)

        return redirect()->route('blood-requests.index')->with('success', 'Blood request recorded.');
    }

    public function show(BloodRequest $bloodRequest)
    {
        $bloodRequest->load('fulfilledBy');

        return view('blood-requests.show', [
            'bloodRequest' => $bloodRequest,
            'clearedUnits' => Donation::clearedUnits($bloodRequest->blood_group),
        ]);
    }

    public function edit(BloodRequest $bloodRequest)
    {
        if (! $bloodRequest->is_open) {
            return redirect()->route('blood-requests.show', $bloodRequest)->with('error', 'Only pending requests can be edited.');
        }

        return view('blood-requests.edit', ['bloodRequest' => $bloodRequest]);
    }

    public function update(BloodRequestRequest $request, BloodRequest $bloodRequest): RedirectResponse
    {
        if (! $bloodRequest->is_open) {
            return redirect()->route('blood-requests.show', $bloodRequest)->with('error', 'Only pending requests can be edited.');
        }

        $bloodRequest->update($request->validated());

        return redirect()->route('blood-requests.show', $bloodRequest)->with('success', 'Blood request updated.');
    }

    public function destroy(BloodRequest $bloodRequest): RedirectResponse
    {
        Gate::authorize('delete-records'); // staff cannot delete

        $bloodRequest->delete();

        return redirect()->route('blood-requests.index')->with('success', 'Blood request deleted.');
    }

    // The admin confirms that the blood was arranged. The system does not move any stock numbers:
    // stock only counts donations, so the page tells the admin to check the real stock first.
    public function fulfil(Request $request, BloodRequest $bloodRequest): RedirectResponse
    {
        $data = $request->validate(['fulfilment_note' => ['nullable', 'string', 'max:255']]);

        if (! $bloodRequest->is_open) {
            return back()->with('error', 'This request is already ' . strtolower($bloodRequest->status) . '.');
        }

        $bloodRequest->forceFill([
            'status' => 'Fulfilled',
            'fulfilled_at' => now(),
            'fulfilled_by' => $request->user()->id,
            'fulfilment_note' => $data['fulfilment_note'] ?? null,
        ])->save();

        return redirect()->route('blood-requests.show', $bloodRequest)->with('success', $bloodRequest->request_code . ' marked as fulfilled.');
    }

    public function cancel(BloodRequest $bloodRequest): RedirectResponse
    {
        if (! $bloodRequest->is_open) {
            return back()->with('error', 'This request is already ' . strtolower($bloodRequest->status) . '.');
        }

        $bloodRequest->forceFill(['status' => 'Cancelled'])->save();

        return redirect()->route('blood-requests.show', $bloodRequest)->with('success', $bloodRequest->request_code . ' cancelled.');
    }
}
