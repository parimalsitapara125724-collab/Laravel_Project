<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Models\CampRegistration;
use App\Models\EmergencyAlertResponse;
use App\Services\AchievementService;
use Carbon\Carbon;
use Illuminate\Http\Request;

/** The donor's personal dashboard. Everything shown here belongs to the logged-in donor only. */
class DashboardController extends Controller
{
    public function index(Request $request, AchievementService $achievements)
    {
        $donor = $request->user()->donor;

        $donations = $donor->donations()->with('camp')->orderByDesc('donation_date')->orderByDesc('id')->get();
        $cleared = $donations->where('screening_status', 'cleared');

        $stats = [
            'donations' => $donations->count(),
            'verified' => $cleared->count(),
            'units' => (int) $cleared->sum('units_collected'),
            'lives' => (int) $cleared->sum('units_collected') * 3, // one unit can help up to three patients (commonly quoted figure)
            'certificates' => $donor->certificates()->where('status', 'valid')->count(),
            'points' => $donor->reward_points,
            'badges' => $donor->achievements()->count(),
        ];

        // Chart: this donor's donations in the last 12 months.
        $start = now()->startOfMonth()->subMonths(11);
        $months = [];
        $labels = [];
        for ($i = 0; $i < 12; $i++) {
            $m = $start->copy()->addMonths($i);
            $months[$m->format('Y-m')] = 0;
            $labels[] = $m->format('M y');
        }
        foreach ($donations as $donation) {
            $key = Carbon::parse($donation->donation_date)->format('Y-m');
            if (isset($months[$key])) {
                $months[$key]++;
            }
        }

        $alerts = EmergencyAlertResponse::query()
            ->where('donor_id', $donor->id)
            ->whereHas('alert', fn ($q) => $q->active())
            ->with('alert')
            ->latest('notified_at')
            ->limit(3)
            ->get();

        $registrations = CampRegistration::query()
            ->where('donor_id', $donor->id)->where('status', 'registered')
            ->whereHas('camp', fn ($q) => $q->where('status', 'Upcoming')->whereDate('camp_date', '>=', today()))
            ->with('camp')->get()->sortBy(fn ($r) => $r->camp->camp_date)->values();

        return view('donor.dashboard', [
            'donor' => $donor,
            'stats' => $stats,
            'recent' => $donations->take(5),
            'alerts' => $alerts,
            'registrations' => $registrations->take(3),
            'registrationCount' => $registrations->count(),
            'badges' => $donor->achievements()->with('reward')->get()->sortByDesc(fn ($a) => $a->reward?->min_donations)->values(),
            'milestone' => $achievements->nextMilestone($donor),
            'status' => $donor->eligibilityStatus(),
            'nextDate' => $donor->nextGuidelineDate(),
            'chartLabels' => $labels,
            'chartData' => array_values($months),
        ]);
    }
}
