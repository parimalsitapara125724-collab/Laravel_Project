@extends('layouts.donor')

@section('title', 'My Camp Bookings')

@section('content')
    <x-page-header title="My Camp Bookings" icon="bi-calendar2-check-fill">
        <a href="{{ route('donor.camps') }}" class="btn btn-brand"><i class="bi bi-geo-alt me-1"></i> Find a camp</a>
    </x-page-header>

    <h2 class="h5 page-title mb-3"><i class="bi bi-calendar-event me-2"></i>Upcoming <span class="badge text-bg-danger ms-1">{{ $upcoming->count() }}</span></h2>
    <div class="row g-3 mb-4">
        @forelse ($upcoming as $reg)
            @php($camp = $reg->camp)
            <div class="col-lg-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <h3 class="h6 mb-1">{{ $camp->camp_name }}</h3>
                            <span class="badge text-bg-danger">{{ $camp->camp_date->format('d M Y') }}</span>
                        </div>
                        <div class="small text-muted mb-3">
                            <div><i class="bi bi-geo-alt me-1"></i>{{ $camp->location }}@if ($camp->pin_code) &middot; {{ $camp->pin_code }}@endif</div>
                            <div><i class="bi bi-clock me-1"></i>Camp hours {{ $camp->time_range }}</div>
                            <div><i class="bi bi-alarm me-1"></i>Your appointment: <strong>{{ $reg->appointment_label ?? 'any time during the camp' }}</strong></div>
                            <div><i class="bi bi-telephone me-1"></i>{{ $camp->organizer_name }}, {{ $camp->contact_number }}</div>
                            <div><i class="bi bi-hash me-1"></i>Reference {{ $reg->registration_code }}</div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            @if ($camp->latitude && $camp->longitude)
                                <a href="https://www.google.com/maps/dir/?api=1&destination={{ $camp->latitude }},{{ $camp->longitude }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary"><i class="bi bi-sign-turn-right me-1"></i>Directions</a>
                            @else
                                <a href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($camp->location) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary"><i class="bi bi-sign-turn-right me-1"></i>Directions</a>
                            @endif
                            <form method="POST" action="{{ route('donor.registrations.cancel', $reg) }}" class="d-inline" onsubmit="return confirm('Cancel your booking for this camp?');">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-x-circle me-1"></i>Cancel booking</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="card shadow-sm"><div class="card-body text-center text-muted py-5">
                <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>You have no upcoming camp booking.
            </div></div></div>
        @endforelse
    </div>

    <h2 class="h5 page-title mb-3"><i class="bi bi-archive me-2"></i>Past and cancelled</h2>
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Camp</th><th>Date</th><th>Appointment</th><th>Status</th></tr></thead>
                <tbody>
                @forelse ($past as $reg)
                    <tr>
                        <td>{{ $reg->camp->camp_name }}<div class="small text-muted">{{ $reg->registration_code }}</div></td>
                        <td>{{ $reg->camp->camp_date->format('d M Y') }}</td>
                        <td>{{ $reg->appointment_label ?? '—' }}</td>
                        <td>
                            @if ($reg->status === 'cancelled')<span class="badge text-bg-secondary">Cancelled</span>
                            @elseif ($reg->camp->status === 'Cancelled')<span class="badge text-bg-danger">Camp cancelled</span>
                            @else<span class="badge text-bg-success">Camp over</span>@endif
                        </td>
                    </tr>
                @empty
                    <x-empty-state :colspan="4" icon="bi-archive" message="Nothing here yet." />
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
