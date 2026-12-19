<?php

namespace App\Http\Controllers;

use App\Http\Requests\CampLocationRequest;
use App\Models\Camp;
use App\Support\Geo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Blood Camp Location Management: where each camp is on the map, and how many donors it can take.
 * (The camp's name, date and organizer are still edited on the normal Donation Camps pages.)
 */
class CampLocationController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(Camp::STATUSES)],
            'map' => ['nullable', Rule::in(['all', 'missing'])],
        ]);

        $camps = Camp::query()
            ->withCount(['registrations as taken_count' => fn ($q) => $q->where('status', 'registered')])
            ->search($request->input('search'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->input('map') === 'missing', fn ($q) => $q->where(fn ($w) => $w->whereNull('latitude')->orWhereNull('longitude')))
            ->orderByDesc('camp_date')
            ->paginate(10)
            ->withQueryString();

        // Pins for the overview map: every camp that has a position (own coordinates or city centre).
        $pins = Camp::query()->where('status', '!=', 'Cancelled')->get()->map(function (Camp $camp) {
            $pos = $camp->position();

            return $pos ? [
                'id' => $camp->id, 'name' => $camp->camp_name, 'lat' => $pos['lat'], 'lng' => $pos['lng'], 'exact' => $pos['exact'],
                'date' => $camp->camp_date->format('d M Y'), 'status' => $camp->status, 'address' => $camp->location,
            ] : null;
        })->filter()->values();

        $stats = [
            'total' => Camp::count(),
            'exact' => Camp::whereNotNull('latitude')->whereNotNull('longitude')->count(),
            'missing' => Camp::where(fn ($q) => $q->whereNull('latitude')->orWhereNull('longitude'))->count(),
        ];

        return view('camp-locations.index', compact('camps', 'pins', 'stats'));
    }

    public function edit(Camp $camp)
    {
        $camp->loadCount(['registrations as taken_count' => fn ($q) => $q->where('status', 'registered')]);

        return view('camp-locations.edit', compact('camp'));
    }

    public function update(CampLocationRequest $request, Camp $camp)
    {
        $data = $request->validated();

        $taken = $camp->registrations()->where('status', 'registered')->count();
        if ((int) $data['capacity'] < $taken) {
            return back()->withInput()->withErrors([
                'capacity' => "{$taken} donor(s) are already registered, so the capacity cannot be lower than {$taken}.",
            ]);
        }

        // Empty text boxes are stored as NULL, not as empty strings.
        foreach (['city', 'area', 'pin_code', 'latitude', 'longitude'] as $field) {
            $data[$field] = ($data[$field] ?? '') === '' ? null : $data[$field];
        }

        $camp->update($data);

        return redirect()->route('camp-locations.index')->with('success', 'Location and capacity of "' . $camp->camp_name . '" saved.');
    }

    // One click: use the city centre as the position of every camp that has no coordinates yet (only when the city is known).
    public function fillFromCity()
    {
        $filled = 0;

        Camp::query()->where(fn ($q) => $q->whereNull('latitude')->orWhereNull('longitude'))->each(function (Camp $camp) use (&$filled) {
            $center = Geo::cityCenter($camp->city) ?? Geo::cityCenter(Geo::cityFromText($camp->location));
            if ($center) {
                $camp->update([
                    'city' => $camp->city ?: ucwords((string) (Geo::cityFromText($camp->location) ?? '')) ?: null,
                    'latitude' => $center['lat'],
                    'longitude' => $center['lng'],
                ]);
                $filled++;
            }
        });

        return back()->with($filled > 0 ? 'success' : 'error', $filled > 0
            ? "{$filled} camp(s) now use the centre of their city as an approximate position. Edit a camp to set the exact spot."
            : 'No camp could be placed: their addresses do not contain a city from config/bloodcamp.php.');
    }
}
