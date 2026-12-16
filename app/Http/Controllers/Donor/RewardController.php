<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Models\DonorReward;
use App\Services\AchievementService;
use Illuminate\Http\Request;

/** Badges, milestones and the leaderboard as the donor sees them. */
class RewardController extends Controller
{
    public function index(Request $request, AchievementService $achievements)
    {
        $donor = $request->user()->donor;

        $earned = $donor->achievements()->with('reward')->get()->keyBy('donor_reward_id');
        $rewards = DonorReward::where('is_active', true)->orderBy('min_donations')->get();

        $leaderboard = $achievements->leaderboard(10);
        $rank = null;
        if ($donor->show_on_leaderboard && $donor->qualified_donations > 0) {
            $rank = 1 + \App\Models\Donor::approved()->where('show_on_leaderboard', true)
                ->where(fn ($q) => $q->where('qualified_donations', '>', $donor->qualified_donations)
                    ->orWhere(fn ($w) => $w->where('qualified_donations', $donor->qualified_donations)->where('reward_points', '>', $donor->reward_points)))
                ->count();
        }

        return view('donor.rewards', [
            'donor' => $donor,
            'rewards' => $rewards,
            'earned' => $earned,
            'milestone' => $achievements->nextMilestone($donor),
            'leaderboard' => $leaderboard,
            'rank' => $rank,
            'countingFrom' => $achievements->nextCountingDate($donor),
            'gap' => $donor->gapDays(),
        ]);
    }
}
