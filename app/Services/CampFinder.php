<?php

namespace App\Services;

use App\Models\Camp;
use App\Models\CampRegistration;
use App\Models\Donor;
use App\Support\Geo;
use Illuminate\Support\Collection;

/**
 * Nearby Blood Camp Finder: search camps by city / area / PIN code, add the distance from the user's position,
 * and split them into upcoming and completed camps. Used by the public page and by the donor dashboard.
 */
class CampFinder
{
    /**
     * @param array{q?: ?string, lat?: mixed, lng?: mixed, radius?: mixed} $filters
     * @return array{upcoming: Collection, completed: Collection, pins: array, user: ?array}
     */
    public function search(array $filters, ?Donor $donor = null): array
    {
        $term = trim((string) ($filters['q'] ?? ''));
        $lat = isset($filters['lat']) && $filters['lat'] !== '' ? (float) $filters['lat'] : null;
        $lng = isset($filters['lng']) && $filters['lng'] !== '' ? (float) $filters['lng'] : null;
        $user = Geo::validPoint($lat, $lng) ? ['lat' => $lat, 'lng' => $lng] : null;
        $radius = isset($filters['radius']) && $filters['radius'] !== '' ? (float) $filters['radius'] : null;

        $base = Camp::query()
            ->where('status', '!=', 'Cancelled')
            ->search($term)
            ->withCount(['registrations as taken_count' => fn ($q) => $q->where('status', 'registered')]);

        $registered = $donor
            ? CampRegistration::where('donor_id', $donor->id)->where('status', 'registered')->get()->keyBy('camp_id')
            : collect();

        $upcomingCamps = (clone $base)->where('status', 'Upcoming')->whereDate('camp_date', '>=', today())->orderBy('camp_date')->orderBy('start_time')->get();
        $completedCamps = (clone $base)
            ->where(fn ($q) => $q->where('status', 'Completed')->orWhere(fn ($w) => $w->where('status', 'Upcoming')->whereDate('camp_date', '<', today())))
            ->orderByDesc('camp_date')->limit(30)->get();

        $upcoming = $this->decorate($upcomingCamps, $user, $radius, $registered, $donor, true);
        $completed = $this->decorate($completedCamps, $user, $radius, $registered, $donor, false);

        $pins = $upcoming->concat($completed)->filter(fn ($row) => $row['position'])->map(fn ($row) => [
            'id' => $row['camp']->id,
            'name' => $row['camp']->camp_name,
            'lat' => $row['position']['lat'],
            'lng' => $row['position']['lng'],
            'approx' => ! $row['position']['exact'],
            'upcoming' => $row['upcoming'],
            'date' => $row['camp']->camp_date->format('d M Y'),
            'time' => $row['camp']->time_range,
            'address' => $row['camp']->location,
            'slots' => $row['slots_left'],
            'distance' => $row['distance_text'],
            'directions' => $row['directions_url'],
            'url' => '#camp-' . $row['camp']->id,
        ])->values()->all();

        return ['upcoming' => $upcoming, 'completed' => $completed, 'pins' => $pins, 'user' => $user];
    }

    private function decorate(Collection $camps, ?array $user, ?float $radius, Collection $registered, ?Donor $donor, bool $upcoming): Collection
    {
        $rows = $camps->map(function (Camp $camp) use ($user, $registered, $donor, $upcoming) {
            $position = $camp->position();
            $distance = ($user && $position) ? Geo::distanceKm($user['lat'], $user['lng'], $position['lat'], $position['lng']) : null;
            $taken = (int) ($camp->taken_count ?? 0);
            $registration = $registered->get($camp->id);

            // Why a donor cannot book (shown on the card; the server re-checks everything when booking).
            $blocked = null;
            if ($upcoming && $donor && ! $registration) {
                $next = $donor->nextGuidelineDate();
                if ($donor->approval_status !== 'approved') {
                    $blocked = 'Your registration is not approved yet.';
                } elseif ($donor->isMedicallyDeferred()) {
                    $blocked = 'Please speak to the medical staff first.';
                } elseif ($next && $next->startOfDay()->gt($camp->camp_date->copy()->startOfDay())) {
                    $blocked = 'Your usual donation gap ends on ' . $next->format('d M Y') . '.';
                } elseif ($camp->slotsLeft($taken) === 0) {
                    $blocked = 'This camp is full.';
                }
            }

            return [
                'camp' => $camp,
                'upcoming' => $upcoming,
                'position' => $position,
                'distance_km' => $distance,
                'distance_text' => Geo::formatKm($distance, $position ? ! $position['exact'] : false),
                'slots_left' => $camp->slotsLeft($taken),
                'taken' => $taken,
                'directions_url' => Geo::directionsUrl($position['lat'] ?? null, $position['lng'] ?? null, $camp->location, $user['lat'] ?? null, $user['lng'] ?? null),
                'registration' => $registration,
                'blocked' => $blocked,
            ];
        });

        if ($radius !== null && $user) {
            $rows = $rows->filter(fn ($row) => $row['distance_km'] !== null && $row['distance_km'] <= $radius);
        }

        if ($user) {
            $rows = $rows->sortBy(fn ($row) => $row['distance_km'] ?? PHP_INT_MAX);
        }

        return $rows->values();
    }
}
