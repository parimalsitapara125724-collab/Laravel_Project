<?php

namespace App\Http\Controllers;

use App\Http\Requests\DonationRequest;
use App\Models\Camp;
use App\Models\Donation;
use App\Models\Donor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class DonationController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'date' => ['nullable', 'date'],
            'screening_status' => ['nullable', Rule::in(array_keys(Donation::SCREENING_STATUSES))],
        ]);

        $search = trim((string) $request->input('search'));

        $donations = Donation::query()
            ->with(['donor', 'camp'])
            ->when($search !== '', function ($q) use ($search) {
                $like = '%' . addcslashes($search, '%_') . '%';
                $q->whereHas('donor', fn ($d) => $d->where('full_name', 'like', $like));
            })
            ->when($request->filled('date'), fn ($q) => $q->whereDate('donation_date', $request->input('date')))
            ->when($request->filled('screening_status'), fn ($q) => $q->where('screening_status', $request->input('screening_status')))
            ->latest('donation_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $totalDonations = Donation::count(); // overall total, not only the filtered page

        return view('donations.index', compact('donations', 'totalDonations'));
    }

    public function create()
    {
        return view('donations.create', $this->formData());
    }

    public function store(DonationRequest $request)
    {
        // Transaction: the donation and the donor's last-donation date are saved together or not at all.
        DB::transaction(function () use ($request) {
            $donation = Donation::create($request->validated());
            $donation->donor->refreshLastDonation();
        });

        return redirect()->route('donations.index')->with('success', 'Donation record added successfully.');
    }

    public function show(Donation $donation)
    {
        $donation->load(['donor', 'camp']);

        return view('donations.show', compact('donation'));
    }

    public function edit(Donation $donation)
    {
        return view('donations.edit', $this->formData($donation->camp_id) + ['donation' => $donation]);
    }

    public function update(DonationRequest $request, Donation $donation)
    {
        DB::transaction(function () use ($request, $donation) {
            $oldDonor = $donation->donor;
            $donation->update($request->validated());

            // The donor may have changed: drop the cached relation so we refresh the NEW donor.
            $donation->load('donor');
            $donation->donor->refreshLastDonation();
            if ($oldDonor && $oldDonor->id !== $donation->donor_id) {
                $oldDonor->refreshLastDonation();
            }
        });

        return redirect()->route('donations.index')->with('success', 'Donation record updated successfully.');
    }

    public function destroy(Donation $donation)
    {
        Gate::authorize('delete-records'); // staff cannot delete

        DB::transaction(function () use ($donation) {
            $donor = $donation->donor;
            $donation->delete();
            $donor?->refreshLastDonation();
        });

        return redirect()->route('donations.index')->with('success', 'Donation record deleted successfully.');
    }

    // Data for the donor / camp dropdowns. Cancelled camps are hidden, except the camp
    // already attached to the record being edited (so the form never loses its value).
    private function formData(?int $currentCampId = null): array
    {
        return [
            'donors' => Donor::approved()->orderBy('full_name')->get(['id', 'full_name', 'blood_group', 'phone']),
            'camps' => Camp::query()
                ->where(function ($q) use ($currentCampId) {
                    $q->where('status', '!=', 'Cancelled');
                    if ($currentCampId) {
                        $q->orWhere('id', $currentCampId);
                    }
                })
                ->orderByDesc('camp_date')
                ->get(['id', 'camp_name', 'camp_date', 'status']),
        ];
    }
}
