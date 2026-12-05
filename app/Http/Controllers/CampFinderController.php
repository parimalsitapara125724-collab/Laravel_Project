<?php

namespace App\Http\Controllers;

use App\Services\CampFinder;
use Illuminate\Http\Request;

/** Public "Find a blood camp near you" page (no login needed; donors log in to register). */
class CampFinderController extends Controller
{
    public function index(Request $request, CampFinder $finder)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'lat' => ['nullable', 'numeric', 'between:-90,90', 'required_with:lng'],
            'lng' => ['nullable', 'numeric', 'between:-180,180', 'required_with:lat'],
            'radius' => ['nullable', 'integer', 'min:1', 'max:500'],
        ]);

        return view('public.camp-finder', $finder->search($filters) + ['filters' => $filters]);
    }
}
