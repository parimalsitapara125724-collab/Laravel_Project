<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReminderController extends Controller
{
    // Donors whose usual gap between donations has ended. This is a contact list for staff,
    // NOT a medical eligibility decision: screening staff decide on the day.
    public function index(Request $request)
    {
        $request->validate(['blood_group' => ['nullable', Rule::in(Donor::BLOOD_GROUPS)]]);

        $donors = Donor::dueForReminder()
            ->when($request->filled('blood_group'), fn ($q) => $q->where('blood_group', $request->input('blood_group')))
            ->orderBy('last_donation_date')
            ->paginate(10)
            ->withQueryString();

        $totalDue = Donor::dueForReminder()->count();

        return view('reminders.index', compact('donors', 'totalDue'));
    }
}
