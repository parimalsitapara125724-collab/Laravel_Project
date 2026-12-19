<?php

namespace App\Http\Controllers;

use App\Http\Requests\DonorRequest;
use App\Models\Donor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class DonorController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'blood_group' => ['nullable', Rule::in(Donor::BLOOD_GROUPS)],
            'search' => ['nullable', 'string', 'max:100'],
            'approval' => ['nullable', Rule::in(Donor::APPROVALS)],
        ]);

        $donors = Donor::query()
            ->search($request->input('search'))
            ->when($request->filled('blood_group'), fn ($q) => $q->where('blood_group', $request->input('blood_group')))
            ->when($request->filled('approval'), fn ($q) => $q->where('approval_status', $request->input('approval')))
            ->latest()
            ->paginate(10)
            ->withQueryString(); // keeps search/filter while paging

        return view('donors.index', compact('donors'));
    }

    public function create()
    {
        return view('donors.create');
    }

    public function store(DonorRequest $request)
    {
        Donor::create($request->validated());

        return redirect()->route('donors.index')->with('success', 'Donor registered successfully.');
    }

    public function show(Donor $donor)
    {
        $donations = $donor->donations()->with('camp')->latest('donation_date')->get();

        return view('donors.show', compact('donor', 'donations'));
    }

    public function edit(Donor $donor)
    {
        return view('donors.edit', compact('donor'));
    }

    public function update(DonorRequest $request, Donor $donor)
    {
        $donor->update($request->validated());

        return redirect()->route('donors.index')->with('success', 'Donor details updated successfully.');
    }

    public function destroy(Donor $donor)
    {
        Gate::authorize('delete-records'); // staff cannot delete

        // Donation history must be preserved, so donors with records cannot be deleted.
        if ($donor->donations()->exists()) {
            return back()->with('error', 'This donor has donation records and cannot be deleted. Delete those records first if this was a mistake.');
        }

        $donor->delete();

        return redirect()->route('donors.index')->with('success', 'Donor deleted successfully.');
    }

    // Printable ID card with a QR code. Only for approved donors. Shows no phone number or address.
    public function card(Donor $donor)
    {
        if ($donor->approval_status !== 'approved') {
            return redirect()->route('donors.show', $donor)->with('error', 'A donor card can only be printed for approved donors.');
        }

        return view('donors.card', compact('donor'));
    }

    // Public registrations wait here until an administrator decides.
    public function approve(Donor $donor)
    {
        $donor->forceFill(['approval_status' => 'approved'])->save();

        return back()->with('success', $donor->full_name . ' approved. The donor can now be used in donation records.');
    }

    public function reject(Donor $donor)
    {
        $donor->forceFill(['approval_status' => 'rejected'])->save();

        return back()->with('success', $donor->full_name . ' rejected. The record is kept but cannot be used in donation records.');
    }
}
