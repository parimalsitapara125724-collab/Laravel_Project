<?php

namespace App\Http\Controllers;

use App\Http\Requests\CampRequest;
use App\Models\Camp;
use App\Services\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CampController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'status' => ['nullable', Rule::in(Camp::STATUSES)],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $camps = Camp::query()
            ->withCount('donations')
            ->search($request->input('search'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->orderByDesc('camp_date')
            ->paginate(10)
            ->withQueryString();

        return view('camps.index', compact('camps'));
    }

    public function create()
    {
        return view('camps.create');
    }

    public function store(CampRequest $request)
    {
        $camp = Camp::create($this->cleanData($request->validated()));

        // E-mail approved donors in the camp's city (written to the mail log when MAIL_MAILER=log).
        $notified = Notifier::campCreated($camp);

        return redirect()->route('camps.index')->with('success', 'Camp created successfully.' . ($notified > 0 ? " {$notified} donor(s) were notified by e-mail." : ''));
    }

    public function show(Camp $camp)
    {
        $donations = $camp->donations()->with('donor')->latest('donation_date')->get();
        $camp->loadCount(['registrations as taken_count' => fn ($q) => $q->where('status', 'registered')]);

        return view('camps.show', compact('camp', 'donations'));
    }

    public function edit(Camp $camp)
    {
        return view('camps.edit', compact('camp'));
    }

    public function update(CampRequest $request, Camp $camp)
    {
        $data = $this->cleanData($request->validated());

        // Capacity can never drop below the number of donors who already registered.
        $taken = $camp->registrations()->where('status', 'registered')->count();
        if (isset($data['capacity']) && (int) $data['capacity'] < $taken) {
            return back()->withInput()->withErrors(['capacity' => "{$taken} donor(s) are already registered, so the capacity cannot be lower than {$taken}."]);
        }

        $camp->update($data);

        return redirect()->route('camps.index')->with('success', 'Camp updated successfully.');
    }

    // Empty optional boxes are not stored as empty text; an empty capacity keeps the database default / old value.
    private function cleanData(array $data): array
    {
        if (($data['capacity'] ?? null) === null) {
            unset($data['capacity']);
        }

        return $data;
    }

    public function destroy(Camp $camp)
    {
        Gate::authorize('delete-records'); // staff cannot delete

        if ($camp->donations()->exists()) {
            return back()->with('error', 'This camp has donation records and cannot be deleted. You can mark it as Cancelled instead.');
        }

        $camp->delete();

        return redirect()->route('camps.index')->with('success', 'Camp deleted successfully.');
    }
}
