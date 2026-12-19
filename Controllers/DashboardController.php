<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use App\Models\Camp;
use App\Models\Donation;
use App\Models\Certificate;
use App\Models\Donor;
use App\Models\DonorAchievement;
use App\Models\DonorReward;
use App\Models\EmergencyAlert;
use App\Services\DonorMatcher;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(DonorMatcher $matcher)
    {
        $stats = [
            'donors' => Donor::approved()->count(),
            'camps' => Camp::count(),
            'donations' => Donation::count(),
            // "Available blood groups" = groups that have at least one cleared donation on record
            'groups' => Donation::where('screening_status', 'cleared')->distinct('blood_group')->count('blood_group'),
        ];

        $recentDonors = Donor::approved()->latest()->take(5)->get();

        $upcomingCamps = Camp::where('status', 'Upcoming')
            ->whereDate('camp_date', '>=', today())
            ->orderBy('camp_date')
            ->take(5)
            ->get();

        // Cleared units per blood group (for the small stock table)
        $groupUnits = Donation::where('screening_status', 'cleared')
            ->selectRaw('blood_group, SUM(units_collected) as units')
            ->groupBy('blood_group')
            ->pluck('units', 'blood_group');

        // Chart 1: donations per month, last 6 months (grouped in PHP so it works on MySQL and SQLite)
        $start = now()->startOfMonth()->subMonths(5);
        $perMonth = [];
        $chartMonths = [];
        for ($i = 0; $i < 6; $i++) {
            $month = $start->copy()->addMonths($i);
            $perMonth[$month->format('Y-m')] = 0;
            $chartMonths[] = $month->format('M Y');
        }
        foreach (Donation::where('donation_date', '>=', $start->toDateString())->pluck('donation_date') as $date) {
            $key = Carbon::parse($date)->format('Y-m');
            if (isset($perMonth[$key])) {
                $perMonth[$key]++;
            }
        }
        $chartCounts = array_values($perMonth);

        // Chart 2: registered (approved) donors by blood group
        $donorsByGroup = Donor::approved()->selectRaw('blood_group, COUNT(*) as total')->groupBy('blood_group')->pluck('total', 'blood_group');
        $groupLabels = Donor::BLOOD_GROUPS;
        $groupCounts = array_map(fn ($g) => (int) ($donorsByGroup[$g] ?? 0), $groupLabels);

        // Things that need an administrator's attention
        $pendingApprovals = Donor::where('approval_status', 'pending')->count();
        $dueReminders = Donor::dueForReminder()->count();
        $openRequests = BloodRequest::open()->count();
        $criticalRequests = BloodRequest::open()->where('urgency', 'Critical')->count();

        // Smart features: statistics for the six new modules
        $smart = [
            'donors' => Donor::approved()->count(),
            'matching' => $matcher->eligibleCount(),
            'active_alerts' => EmergencyAlert::active()->count(),
            'upcoming_camps' => Camp::where('status', 'Upcoming')->whereDate('camp_date', '>=', today())->count(),
            'verified_donations' => Donation::where('screening_status', 'cleared')->count(),
            'certificates' => Certificate::where('status', 'valid')->count(),
            'donor_logins' => Donor::whereNotNull('user_id')->count(),
        ];
        $topBadges = DonorReward::query()->withCount('achievements')->where('is_active', true)->orderByDesc('min_donations')->get();
        $recentAchievements = DonorAchievement::with(['donor', 'reward'])->latest('awarded_at')->latest('id')->limit(5)->get();
        $activeAlerts = EmergencyAlert::active()->latest('id')->limit(3)->get();

        return view('dashboard', compact(
            'smart', 'topBadges', 'recentAchievements', 'activeAlerts',
            'stats', 'recentDonors', 'upcomingCamps', 'groupUnits',
            'chartMonths', 'chartCounts', 'groupLabels', 'groupCounts', 'pendingApprovals', 'dueReminders', 'openRequests', 'criticalRequests'
        ));
    }
}
