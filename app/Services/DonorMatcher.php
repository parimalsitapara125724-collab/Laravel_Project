<?php

namespace App\Services;

use App\Models\Donor;
use App\Support\BloodGroups;
use App\Support\Geo;
use Illuminate\Support\Collection;

/**
 * Smart Donor Matching.
 *
 * Finds approved donors of the needed blood group (optionally compatible groups too), keeps only those who
 * are not medically deferred and whose usual donation gap is over, and ranks them:
 *   1. by distance (when the target place and the donor have a location, see App\Support\Geo),
 *   2. then by how well the PIN code / area / city match.
 *
 * Eligibility here is a GUIDELINE. The medical staff always make the real decision at the camp.
 *
 * Criteria keys: blood_group (required), include_compatible, city, area, pin_code, latitude, longitude,
 * radius_km, include_waiting (also list donors still inside the usual gap), limit.
 */
class DonorMatcher
{
    /**
     * @return array{rows: Collection, total_checked: int, excluded: array<string,int>, target: ?array, groups: array}
     */
    public function find(array $criteria): array
    {
        $recipientGroup = (string) ($criteria['blood_group'] ?? '');
        $groups = BloodGroups::donorGroupsFor($recipientGroup, (bool) ($criteria['include_compatible'] ?? false));

        $city = $this->clean($criteria['city'] ?? null);
        $area = $this->clean($criteria['area'] ?? null);
        $pin = $this->clean($criteria['pin_code'] ?? null);
        $radius = isset($criteria['radius_km']) && $criteria['radius_km'] !== '' ? (float) $criteria['radius_km'] : null;
        $includeWaiting = (bool) ($criteria['include_waiting'] ?? false);
        $limit = (int) ($criteria['limit'] ?? 500);

        // Where are we searching around? Exact coordinates if given, otherwise the centre of the city.
        $target = Geo::positionOf(
            isset($criteria['latitude']) && $criteria['latitude'] !== '' ? (float) $criteria['latitude'] : null,
            isset($criteria['longitude']) && $criteria['longitude'] !== '' ? (float) $criteria['longitude'] : null,
            $city
        );

        $excluded = ['deferred' => 0, 'waiting' => 0, 'far' => 0];

        // Only approved donors of the right group are ever loaded (unapproved donors are excluded by the query).
        $candidates = Donor::approved()
            ->whereIn('blood_group', $groups)
            ->get();

        $latestDonation = $this->latestDonationStatus($candidates->pluck('id')->all());

        $rows = collect();
        foreach ($candidates as $donor) {
            if (($latestDonation[$donor->id] ?? null) === 'deferred') {
                $excluded['deferred']++;
                continue;
            }

            $next = $donor->nextGuidelineDate();
            $waiting = $next !== null && $next->startOfDay()->gt(today());
            if ($waiting && ! $includeWaiting) {
                $excluded['waiting']++;
                continue;
            }

            // Location score: PIN match 3, area match 2, city match 1.
            $level = 0;
            if ($pin !== null && $donor->pin_code !== null && $donor->pin_code === $pin) {
                $level = 3;
            } elseif ($area !== null && $donor->area !== null && mb_stripos($donor->area, $area) !== false) {
                $level = 2;
            } elseif ($city !== null && mb_strtolower(trim($donor->city)) === mb_strtolower($city)) {
                $level = 1;
            }

            $position = $donor->position();
            $distance = ($target && $position) ? Geo::distanceKm($target['lat'], $target['lng'], $position['lat'], $position['lng']) : null;
            $approx = $position ? (! $position['exact'] || ! ($target['exact'] ?? false)) : true;

            // A donor passes the location filter when no place was given, when one of city / area / PIN matches,
            // or when the donor lives within the chosen radius.
            $hasLocationFilter = $city !== null || $area !== null || $pin !== null;
            $withinRadius = $radius !== null && $distance !== null && $distance <= $radius;
            if ($hasLocationFilter && $level === 0 && ! $withinRadius) {
                $excluded['far']++;
                continue;
            }
            if (! $hasLocationFilter && $radius !== null && ! $withinRadius) {
                $excluded['far']++;
                continue;
            }

            $rows->push([
                'donor' => $donor,
                'level' => $level,
                'level_label' => match ($level) { 3 => 'Same PIN code', 2 => 'Same area', 1 => 'Same city', default => $withinRadius ? 'Nearby' : 'Other location' },
                'distance_km' => $distance,
                'distance_text' => Geo::formatKm($distance, $approx),
                'exact_group' => $donor->blood_group === $recipientGroup,
                'waiting' => $waiting,
                'next_date' => $next,
            ]);
        }

        // Exact blood group first, then nearest first when distances exist (donors without a distance come after,
        // ordered by how well the PIN / area / city match). Donors still inside the usual gap are always last.
        $sorted = $rows->sort(function (array $a, array $b) {
            return [$a['waiting'], ! $a['exact_group'], $a['distance_km'] === null, $a['distance_km'] ?? 0, $b['level'], $a['donor']->full_name]
                <=> [$b['waiting'], ! $b['exact_group'], $b['distance_km'] === null, $b['distance_km'] ?? 0, $a['level'], $b['donor']->full_name];
        })->values();

        return [
            'rows' => $sorted->take($limit)->values(),
            'total_checked' => $candidates->count(),
            'excluded' => $excluded,
            'target' => $target,
            'groups' => $groups,
        ];
    }

    /** Donors that can be alerted for an emergency: eligible, same group (or compatible), in the city or within the radius. */
    public function forEmergency(\App\Models\EmergencyAlert $alert): Collection
    {
        $result = $this->find([
            'blood_group' => $alert->blood_group,
            'include_compatible' => $alert->include_compatible,
            'city' => $alert->city,
            'pin_code' => $alert->pin_code,
            'latitude' => $alert->latitude,
            'longitude' => $alert->longitude,
            'radius_km' => config('bloodcamp.emergency_radius_km', 25),
            'limit' => (int) config('bloodcamp.emergency_notify_limit', 200),
        ]);

        return $result['rows'];
    }

    /** How many approved donors are eligible right now (not deferred, usual gap over). Used by the admin statistics. */
    public function eligibleCount(): int
    {
        $donors = Donor::approved()->get();
        $latest = $this->latestDonationStatus($donors->pluck('id')->all());

        return $donors->filter(function (Donor $donor) use ($latest) {
            if (($latest[$donor->id] ?? null) === 'deferred') {
                return false;
            }
            $next = $donor->nextGuidelineDate();

            return $next === null || ! $next->startOfDay()->gt(today());
        })->count();
    }

    /** donor id => screening status of that donor's most recent donation record. One query for all donors. */
    private function latestDonationStatus(array $donorIds): array
    {
        if ($donorIds === []) {
            return [];
        }

        $status = [];
        $rows = \App\Models\Donation::query()
            ->whereIn('donor_id', $donorIds)
            ->orderBy('donor_id')
            ->orderByDesc('donation_date')
            ->orderByDesc('id')
            ->get(['donor_id', 'screening_status']);

        foreach ($rows as $row) {
            $status[$row->donor_id] ??= $row->screening_status; // first row per donor = the latest one
        }

        return $status;
    }

    private function clean(mixed $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }
}
