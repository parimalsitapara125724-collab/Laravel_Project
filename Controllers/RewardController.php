<?php

namespace App\Http\Controllers;

use App\Http\Requests\RewardRuleRequest;
use App\Models\DonorAchievement;
use App\Models\DonorReward;
use App\Services\AchievementService;
use Illuminate\Support\Facades\Gate;

/**
 * Donor Rewards management: achievement rules (admin), leaderboard and recent achievements (all staff).
 */
class RewardController extends Controller
{
    public function index(AchievementService $achievements)
    {
        $rewards = DonorReward::query()->withCount('achievements')->orderBy('min_donations')->get();
        $recent = DonorAchievement::with(['donor', 'reward'])->latest('awarded_at')->latest('id')->limit(10)->get();
        $leaderboard = $achievements->leaderboard(10);

        return view('rewards.index', [
            'rewards' => $rewards,
            'recent' => $recent,
            'leaderboard' => $leaderboard,
            'chartLabels' => $rewards->pluck('name')->all(),
            'chartData' => $rewards->pluck('achievements_count')->all(),
            'gapMale' => config('bloodcamp.donation_gap_days.male'),
            'gapFemale' => config('bloodcamp.donation_gap_days.female'),
        ]);
    }

    public function store(RewardRuleRequest $request, AchievementService $achievements)
    {
        $reward = new DonorReward($request->validated());
        $reward->is_active = $request->boolean('is_active', true);
        $reward->save();

        $achievements->syncAll(); // donors who already qualify get the new badge

        return redirect()->route('rewards.index')->with('success', 'Badge "' . $reward->name . '" created.');
    }

    public function update(RewardRuleRequest $request, DonorReward $reward, AchievementService $achievements)
    {
        $reward->fill($request->validated());
        $reward->is_active = $request->boolean('is_active');
        $reward->save();

        $achievements->syncAll();

        return redirect()->route('rewards.index')->with('success', 'Badge "' . $reward->name . '" updated. Donor totals were recalculated.');
    }

    public function destroy(DonorReward $reward)
    {
        Gate::authorize('manage-rewards');

        // Badges that donors already earned are history: switch the rule off instead of deleting it.
        if ($reward->achievements()->exists()) {
            return back()->with('error', 'Donors have already earned "' . $reward->name . '", so it cannot be deleted. Switch it off instead.');
        }

        $reward->delete();

        return redirect()->route('rewards.index')->with('success', 'Badge deleted.');
    }

    // Recalculate every donor (useful after importing old donation records).
    public function recalculate(AchievementService $achievements)
    {
        Gate::authorize('manage-rewards');

        $count = $achievements->syncAll();

        return back()->with('success', "Badges and points recalculated for {$count} donor(s).");
    }
}
