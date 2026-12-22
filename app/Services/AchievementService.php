<?php

namespace App\Services;

use App\Models\Donation;
use App\Models\Donor;
use App\Models\DonorAchievement;
use App\Models\DonorReward;
use Illuminate\Support\Collection;

/**
 * Donor rewards and badges.
 *
 * SAFETY RULE: a donation only counts when
 *   1. its medical screening was CLEARED (verified), and
 *   2. at least the usual gap (90 days men / 120 days women, see config/bloodcamp.php) has passed since the
 *      previous counted donation.
 * So no badge, point or leaderboard rank can ever reward donating more often than is considered safe.
 */
class AchievementService
{
    /** Donations that count towards rewards, oldest first. */
    public function qualifyingDonations(Donor $donor): Collection
    {
        $gap = $donor->gapDays();
        $kept = collect();
        $lastDate = null;

        $cleared = $donor->donations()->where('screening_status', 'cleared')->orderBy('donation_date')->orderBy('id')->get();

        foreach ($cleared as $donation) {
            if ($lastDate === null || $lastDate->copy()->addDays($gap)->lte($donation->donation_date)) {
                $kept->push($donation);
                $lastDate = $donation->donation_date;
            }
        }

        return $kept;
    }

    /** Recalculate one donor: award new badges, withdraw badges whose donations no longer exist, refresh cached totals. */
    public function syncFor(Donor $donor): void
    {
        $qualifying = $this->qualifyingDonations($donor);
        $count = $qualifying->count();

        $rewards = DonorReward::query()->where('is_active', true)->orderBy('min_donations')->get();
        $earned = $donor->achievements()->get()->keyBy('donor_reward_id');

        foreach ($rewards as $reward) {
            if ($count >= $reward->min_donations && ! $earned->has($reward->id)) {
                DonorAchievement::create([
                    'donor_id' => $donor->id,
                    'donor_reward_id' => $reward->id,
                    'donation_id' => $qualifying->get($reward->min_donations - 1)?->id,
                    'donations_at_award' => $count,
                    'awarded_at' => $qualifying->get($reward->min_donations - 1)?->donation_date?->copy()->endOfDay() ?? now(),
                ]);
            }
        }

        // A badge is withdrawn only when the verified donations behind it are gone (record deleted or no longer cleared).
        // Changing a rule later never takes a badge away.
        foreach ($earned as $achievement) {
            if ($count < $achievement->donations_at_award && $count < ($achievement->reward?->min_donations ?? PHP_INT_MAX)) {
                $achievement->delete();
            }
        }

        $points = (int) $donor->achievements()->with('reward')->get()->sum(fn ($a) => $a->reward?->points ?? 0);

        $donor->forceFill(['qualified_donations' => $count, 'reward_points' => $points])->saveQuietly();
    }

    public function syncAll(): int
    {
        $total = 0;
        Donor::query()->orderBy('id')->chunkById(200, function ($donors) use (&$total) {
            foreach ($donors as $donor) {
                $this->syncFor($donor);
                $total++;
            }
        });

        return $total;
    }

    /** Top donors for the leaderboard. Only donors who agreed to be listed, with masked names. */
    public function leaderboard(int $limit = 10): Collection
    {
        return Donor::approved()
            ->where('show_on_leaderboard', true)
            ->where('qualified_donations', '>', 0)
            ->orderByDesc('qualified_donations')
            ->orderByDesc('reward_points')
            ->orderBy('id')
            ->limit($limit)
            ->get(['id', 'full_name', 'city', 'qualified_donations', 'reward_points']);
    }

    /** What the donor still needs for the next badge. */
    public function nextMilestone(Donor $donor): ?array
    {
        $next = DonorReward::query()
            ->where('is_active', true)
            ->where('min_donations', '>', $donor->qualified_donations)
            ->orderBy('min_donations')
            ->first();

        if (! $next) {
            return null;
        }

        $previous = DonorReward::query()
            ->where('is_active', true)
            ->where('min_donations', '<=', $donor->qualified_donations)
            ->max('min_donations') ?? 0;

        $span = max(1, $next->min_donations - $previous);

        return [
            'reward' => $next,
            'remaining' => $next->min_donations - $donor->qualified_donations,
            'percent' => (int) round((($donor->qualified_donations - $previous) / $span) * 100),
        ];
    }

    /** Date from which the donor's next donation would count (the usual gap after the last counted one). */
    public function nextCountingDate(Donor $donor): ?\Carbon\Carbon
    {
        $last = $this->qualifyingDonations($donor)->last();

        return $last?->donation_date?->copy()->addDays($donor->gapDays());
    }
}
