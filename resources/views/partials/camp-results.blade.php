{{-- Search box, map and the upcoming / completed camp lists.
     Needs: $upcoming, $completed, $pins, $user, $filters, $action (form url). Optional: $donor (logged-in donor). --}}
@php($donor = $donor ?? null)
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ $action }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label for="q" class="form-label small fw-semibold mb-1">Search by city, area or PIN code</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" id="q" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" class="form-control" placeholder="e.g. Rajkot, Kalawad Road or 360001">
                </div>
            </div>
            <div class="col-md-3">
                <label for="radius" class="form-label small fw-semibold mb-1">Within (km of my location)</label>
                <select id="radius" name="radius" class="form-select">
                    <option value="">Any distance</option>
                    @foreach ([5, 10, 25, 50, 100] as $km)
                        <option value="{{ $km }}" @selected((string) ($filters['radius'] ?? '') === (string) $km)>{{ $km }} km</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex flex-wrap gap-2">
                <input type="hidden" name="lat" value="{{ $filters['lat'] ?? '' }}">
                <input type="hidden" name="lng" value="{{ $filters['lng'] ?? '' }}">
                <button type="submit" class="btn btn-brand flex-fill"><i class="bi bi-funnel me-1"></i> Search</button>
                <button type="button" class="btn btn-outline-brand flex-fill" data-use-location><i class="bi bi-crosshair me-1"></i> Use my location</button>
                <a href="{{ $action }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
        @if ($user)
            <div class="small text-muted mt-2"><i class="bi bi-geo me-1"></i>Distances are measured in a straight line from your location. Tap "Directions" for the road route.</div>
        @elseif (! empty($filters['radius']))
            <div class="small text-warning mt-2"><i class="bi bi-info-circle me-1"></i>Press "Use my location" so the distance filter can work.</div>
        @endif
    </div>
</div>

@include('partials.camp-map', ['pins' => $pins, 'user' => $user, 'small' => false])
<div class="small text-muted mt-2 mb-4">
    <span class="me-3"><i class="bi bi-circle-fill text-danger"></i> Upcoming</span>
    <span class="me-3"><i class="bi bi-circle-fill text-secondary"></i> Completed</span>
    <span><i class="bi bi-circle-fill text-primary"></i> You</span>
    &middot; A camp without exact coordinates is shown at the centre of its city.
</div>

<h2 class="h5 page-title mb-3"><i class="bi bi-calendar-event me-2"></i>Upcoming camps <span class="badge text-bg-danger ms-1">{{ $upcoming->count() }}</span></h2>
<div class="row g-3 mb-4">
    @forelse ($upcoming as $row)
        @php($camp = $row['camp'])
        <div class="col-lg-6">
            <div class="card camp-card shadow-sm h-100" id="camp-{{ $camp->id }}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <h3 class="h6 mb-1">{{ $camp->camp_name }}</h3>
                        <span class="badge text-bg-danger">{{ $camp->camp_date->format('d M Y') }}</span>
                    </div>
                    <div class="small text-muted mb-2">
                        <div><i class="bi bi-geo-alt me-1"></i>{{ $camp->location }}@if ($camp->pin_code) &middot; {{ $camp->pin_code }}@endif</div>
                        <div><i class="bi bi-clock me-1"></i>{{ $camp->time_range }}
                            @if ($row['distance_text']) &middot; <i class="bi bi-signpost-split me-1"></i><strong>{{ $row['distance_text'] }}</strong> away @endif</div>
                        <div><i class="bi bi-telephone me-1"></i>{{ $camp->organizer_name }}, {{ $camp->contact_number }}</div>
                    </div>

                    @php($pct = $camp->capacity > 0 ? min(100, round($row['taken'] / $camp->capacity * 100)) : 100)
                    <div class="d-flex justify-content-between small mb-1">
                        <span>{{ $row['slots_left'] }} of {{ $camp->capacity }} slots available</span>
                        <span class="text-muted">{{ $row['taken'] }} booked</span>
                    </div>
                    <div class="progress slot-bar mb-3"><div class="progress-bar {{ $row['slots_left'] === 0 ? 'bg-secondary' : 'bg-danger' }}" style="width: {{ $pct }}%"></div></div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ $row['directions_url'] }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary"><i class="bi bi-sign-turn-right me-1"></i>Directions</a>
                        @if ($row['position'])
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-focus-camp><i class="bi bi-map me-1"></i>Map</button>
                        @endif

                        @if (! $donor)
                            <a href="{{ route('login') }}" class="btn btn-sm btn-brand"><i class="bi bi-box-arrow-in-right me-1"></i>Log in to register</a>
                        @elseif ($row['registration'])
                            <span class="badge text-bg-success align-self-center"><i class="bi bi-check-circle me-1"></i>You are registered
                                @if ($row['registration']->appointment_label) ({{ $row['registration']->appointment_label }})@endif</span>
                            <form method="POST" action="{{ route('donor.registrations.cancel', $row['registration']) }}" class="d-inline"
                                  onsubmit="return confirm('Cancel your registration for this camp?');">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                            </form>
                        @elseif ($row['blocked'])
                            <span class="small text-muted align-self-center"><i class="bi bi-info-circle me-1"></i>{{ $row['blocked'] }}</span>
                        @else
                            <button type="button" class="btn btn-sm btn-brand" data-bs-toggle="collapse" data-bs-target="#reg-{{ $camp->id }}"><i class="bi bi-calendar-plus me-1"></i>Register</button>
                        @endif
                    </div>

                    @if ($donor && ! $row['registration'] && ! $row['blocked'])
                        <div class="collapse mt-3 @if (old('camp_form') == $camp->id && $errors->any()) show @endif" id="reg-{{ $camp->id }}">
                            <form method="POST" action="{{ route('donor.camps.register', $camp) }}" class="border rounded p-3">
                                @csrf
                                <input type="hidden" name="camp_form" value="{{ $camp->id }}">
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold mb-1" for="time-{{ $camp->id }}">Preferred time (optional)</label>
                                    <input type="time" id="time-{{ $camp->id }}" name="appointment_time" class="form-control form-control-sm"
                                           min="{{ substr($camp->start_time, 0, 5) }}" max="{{ substr($camp->end_time, 0, 5) }}"
                                           value="{{ old('camp_form') == $camp->id ? old('appointment_time') : '' }}">
                                    <div class="form-text">Between {{ $camp->time_range }}.</div>
                                </div>
                                <div class="mb-2">
                                    <input type="text" name="notes" maxlength="255" class="form-control form-control-sm" placeholder="Note for the organizer (optional)"
                                           value="{{ old('camp_form') == $camp->id ? old('notes') : '' }}">
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="health_confirmation" value="1" id="health-{{ $camp->id }}" required>
                                    <label class="form-check-label small" for="health-{{ $camp->id }}">I feel well and understand the medical staff will screen me on the day.</label>
                                </div>
                                <button type="submit" class="btn btn-sm btn-brand"><i class="bi bi-check-lg me-1"></i>Confirm registration</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card shadow-sm"><div class="card-body text-center text-muted py-5">
            <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>
            No upcoming camps match your search.
            @if (! empty($filters['q']) || $user)<div class="small mt-1">Try a bigger distance, another city or clear the search.</div>@endif
        </div></div></div>
    @endforelse
</div>

<h2 class="h5 page-title mb-3"><i class="bi bi-check2-circle me-2"></i>Completed camps <span class="badge text-bg-secondary ms-1">{{ $completed->count() }}</span></h2>
<div class="card shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Camp</th><th>Date</th><th>Location</th>@if ($user)<th>Distance</th>@endif</tr></thead>
            <tbody>
            @forelse ($completed as $row)
                <tr id="camp-{{ $row['camp']->id }}">
                    <td class="fw-semibold">{{ $row['camp']->camp_name }}</td>
                    <td>{{ $row['camp']->camp_date->format('d M Y') }}</td>
                    <td>{{ $row['camp']->location }}</td>
                    @if ($user)<td>{{ $row['distance_text'] ?? '—' }}</td>@endif
                </tr>
            @empty
                <x-empty-state :colspan="$user ? 4 : 3" message="No completed camps to show." />
            @endforelse
            </tbody>
        </table>
    </div>
</div>
