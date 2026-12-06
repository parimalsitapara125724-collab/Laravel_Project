<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/** The donor's own donation history. */
class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $donor = $request->user()->donor;

        $donations = $donor->donations()->with(['camp', 'certificate'])->orderByDesc('donation_date')->orderByDesc('id')->paginate(10);

        return view('donor.history', [
            'donor' => $donor,
            'donations' => $donations,
            'verified' => $donor->donations()->where('screening_status', 'cleared')->count(),
            'units' => (int) $donor->donations()->where('screening_status', 'cleared')->sum('units_collected'),
        ]);
    }
}
