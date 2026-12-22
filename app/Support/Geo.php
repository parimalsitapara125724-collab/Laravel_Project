<?php

namespace App\Support;

/**
 * Small location helpers used by donor matching, emergency alerts and the camp finder.
 * Nothing here calls an external service: distances are calculated with the Haversine formula.
 */
class Geo
{
    private const EARTH_RADIUS_KM = 6371.0088;

    /** Straight-line distance in kilometres between two points (Haversine formula). */
    public static function distanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return self::EARTH_RADIUS_KM * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    /** Approximate centre of a city from config/bloodcamp.php, or null if the city is not listed. */
    public static function cityCenter(?string $city): ?array
    {
        $key = mb_strtolower(trim((string) $city));
        if ($key === '') {
            return null;
        }

        $point = config('bloodcamp.city_coordinates.' . str_replace('.', '', $key));

        return is_array($point) ? ['lat' => (float) $point[0], 'lng' => (float) $point[1]] : null;
    }

    /** Find a known city name inside a free-text address, e.g. "Civil Hospital, Rajkot" -> "rajkot". */
    public static function cityFromText(?string $text): ?string
    {
        $haystack = mb_strtolower((string) $text);
        if ($haystack === '') {
            return null;
        }

        $best = null;
        foreach (array_keys((array) config('bloodcamp.city_coordinates', [])) as $city) {
            if (str_contains($haystack, (string) $city) && ($best === null || mb_strlen($city) > mb_strlen($best))) {
                $best = (string) $city;
            }
        }

        return $best;
    }

    /**
     * Best available position for a record: its own latitude/longitude ("exact"),
     * otherwise the centre of its city ("approx"), otherwise null.
     *
     * @return array{lat: float, lng: float, exact: bool}|null
     */
    public static function positionOf(?float $lat, ?float $lng, ?string $city, ?string $fallbackText = null): ?array
    {
        if ($lat !== null && $lng !== null && self::validPoint($lat, $lng)) {
            return ['lat' => $lat, 'lng' => $lng, 'exact' => true];
        }

        $center = self::cityCenter($city) ?? self::cityCenter(self::cityFromText($fallbackText));

        return $center ? $center + ['exact' => false] : null;
    }

    public static function validPoint(?float $lat, ?float $lng): bool
    {
        return $lat !== null && $lng !== null && $lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180;
    }

    /** "12.4 km" / "850 m". */
    public static function formatKm(?float $km, bool $approx = false): ?string
    {
        if ($km === null) {
            return null;
        }

        $text = $km < 1 ? round($km * 1000 / 10) * 10 . ' m' : number_format($km, $km < 10 ? 1 : 0) . ' km';

        return ($approx ? '≈ ' : '') . $text;
    }

    /** Google Maps "directions" link. Works without any API key. */
    public static function directionsUrl(?float $lat, ?float $lng, ?string $addressText = null, ?float $fromLat = null, ?float $fromLng = null): string
    {
        $destination = ($lat !== null && $lng !== null) ? $lat . ',' . $lng : (string) $addressText;
        $query = ['api' => 1, 'destination' => $destination];
        if ($fromLat !== null && $fromLng !== null) {
            $query['origin'] = $fromLat . ',' . $fromLng;
        }

        return 'https://www.google.com/maps/dir/?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
    }
}
