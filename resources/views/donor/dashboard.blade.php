@extends('layouts.donor')

@section('title', 'My Dashboard')

@section('content')
    @php
        $initial = mb_strtoupper(mb_substr($donor->full_name, 0, 1));
        $statusText = match ($status) {
            'eligible' => ['success', 'bi-check-circle-fill', 'You can donate again by the usual guideline.'],
            'waiting' => ['info', 'bi-hourglass-split', 'The usual rest period ends on ' . $nextDate?->format('d M Y') . '. You will be asked again then.'],
            'deferred' => ['warning', 'bi-exclamation-triangle-fill', 'Your latest screening result was a deferral. Please speak to the medical staff.'],
            default => ['secondary', 'bi-person-exclamation', 'Your donor registration is waiting for approval.'],
        };
    @endphp

    <div class="donor-hero p-4 mb-4 shadow-sm">
        <div class="d-flex flex-wrap align-items-center gap-3">
            <div class="avatar-circle">{{ $initial }}</div>
            <div class="flex-grow-1">
                <div class="small opacity-75">Welcome back</div>
                <h1 class="h3 mb-1">{{ $donor->full_name }}</h1>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="badge badge-blood">{{ $donor->blood_group }}</span>
                    <span class="small opacity-75">{{ $donor->donor_code }} &middot; {{ $donor->city }}</span>
                </div>
            </div>
            <div class="text-md-end">
                <a href="{{ route('donor.camps') }}" class="btn btn-light"><i class="bi bi-geo-alt-fill me-1 text-danger"></i>Find a blood camp</a>
            </div>
        </div>
    </div>

    <div class="alert alert-{{ $statusText[0] }} d-flex align-items-start gap-2">
        <i class="bi {{ $statusText[1] }} fs-5"></i>
        <div>{{ $statusText[2] }}
            <div class="small opacity-75">This is a general guideline only. The medical staff at the screening desk always decide if you may donate.</div></div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3"><div class="card stat-card shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-droplet-fill"></i></div>
            <div><div class="stat-value">{{ $stats['verified'] }}</div><div class="text-muted small">Verified donations</div></div>
        </div></div></div>
        <div class="col-6 col-xl-3"><div class="card stat-card dark shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-heart-pulse-fill"></i></div>
            <div><div class="stat-value">{{ $stats['lives'] }}</div><div class="text-muted small">Lives you can help</div></div>
        </div></div></div>
        <div class="col-6 col-xl-3"><div class="card stat-card slate shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-trophy-fill"></i></div>
            <div><div class="stat-value">{{ $stats['badges'] }}</div><div class="text-muted small">Badges &middot; {{ $stats['points'] }} pts</div></div>
        </div></div></div>
        <div class="col-6 col-xl-3"><div class="card stat-card shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-patch-check-fill"></i></div>
            <div><div class="stat-value">{{ $stats['certificates'] }}</div><div class="text-muted small">Certificates</div></div>
        </div></div></div>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            @if ($alerts->isNotEmpty())
                <div class="card alert-card critical shadow-sm mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><span class="pulse-dot me-2"></span>Emergency blood requests for you</span>
                        <a href="{{ route('donor.alerts') }}" class="small">Open all</a>
                    </div>
                    <ul class="list-group list-group-flush">
                        @foreach ($alerts as $r)
                            <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <span class="badge badge-blood me-1">{{ $r->alert->blood_group }}</span>
                                    <strong>{{ $r->alert->hospital_name }}</strong>, {{ $r->alert->city }}
                                    <span class="badge text-bg-{{ $r->alert->urgency_badge }} ms-1">{{ $r->alert->urgency }}</span>
                                    <div class="small text-muted">{{ $r->alert->units_required }} {{ $r->alert->units_required === 1 ? 'unit' : 'units' }}
                                        @if ($r->alert->needed_by) &middot; needed by {{ $r->alert->needed_by->format('d M, h:i A') }}@endif</div>
                                </div>
                                <span class="badge text-bg-{{ $r->response_badge }}">{{ $r->response_label }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card shadow-sm mb-4">
                <div class="card-header"><i class="bi bi-graph-up-arrow me-2 text-danger"></i>My donations <span class="text-muted fw-normal small">(last 12 months)</span></div>
                <div class="card-body"><div style="position:relative;height:230px"><canvas id="myChart"></canvas></div></div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history me-2 text-danger"></i>Recent donations</span>
                    <a href="{{ route('donor.history') }}" class="small">Full history</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Date</th><th>Camp</th><th>Units</th><th>Screening</th></tr></thead>
                        <tbody>
                        @forelse ($recent as $donation)
                            <tr>
                                <td>{{ $donation->donation_date->format('d M Y') }}</td>
                                <td>{{ $donation->camp?->camp_name ?? '—' }}</td>
                                <td>{{ $donation->units_collected }}</td>
                                <td><span class="badge text-bg-{{ $donation->screening_badge }}">{{ $donation->screening_label }}</span></td>
                            </tr>
                        @empty
                            <x-empty-state :colspan="4" icon="bi-droplet" message="No donation recorded yet. Your first one is waiting!" />
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="card shadow-sm mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-calendar2-check-fill me-2 text-danger"></i>Upcoming camp bookings</span>
                    <a href="{{ route('donor.registrations') }}" class="small">All bookings ({{ $registrationCount }})</a>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse ($registrations as $reg)
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <span class="fw-semibold">{{ $reg->camp->camp_name }}</span>
                                <span class="badge text-bg-danger">{{ $reg->camp->camp_date->format('d M') }}</span>
                            </div>
                            <div class="small text-muted"><i class="bi bi-geo-alt"></i> {{ $reg->camp->location }}
                                &middot; <i class="bi bi-clock"></i> {{ $reg->appointment_label ?? $reg->camp->time_range }}</div>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-4">
                            <i class="bi bi-calendar-x fs-2 d-block"></i>No upcoming bookings.
                            <div><a href="{{ route('donor.camps') }}">Find a camp near you</a></div>
                        </li>
                    @endforelse
                </ul>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-trophy-fill me-2 text-danger"></i>My badges</span>
                    <a href="{{ route('donor.rewards') }}" class="small">Rewards</a>
                </div>
                <div class="card-body">
                    @if ($badges->isNotEmpty())
                        <div class="d-flex flex-wrap gap-3 mb-3">
                            @foreach ($badges as $a)
                                <div class="text-center" style="width:84px" title="{{ $a->reward?->description }}">
                                    <span class="award-badge tier-{{ $a->reward?->tier ?? 'red' }} mx-auto"><i class="bi {{ $a->reward?->icon ?? 'bi-award-fill' }}"></i></span>
                                    <div class="small fw-semibold mt-1">{{ $a->reward?->name }}</div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-3">No badge yet. Your first verified donation earns one.</p>
                    @endif

                    @if ($milestone)
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Next: <strong>{{ $milestone['reward']->name }}</strong></span>
                            <span>{{ $milestone['remaining'] }} more {{ $milestone['remaining'] === 1 ? 'donation' : 'donations' }}</span>
                        </div>
                        <div class="progress" style="height:8px"><div class="progress-bar bg-danger" style="width: {{ $milestone['percent'] }}%"></div></div>
                    @else
                        <div class="small text-success"><i class="bi bi-stars me-1"></i>You have reached the highest badge. Thank you!</div>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header"><i class="bi bi-person-lines-fill me-2 text-danger"></i>My details</div>
                <div class="card-body">
                    <dl class="row detail-list mb-2">
                        <dt class="col-5">Last donation</dt><dd class="col-7">{{ $donor->last_donation_date?->format('d M Y') ?? 'None yet' }}</dd>
                        <dt class="col-5">Mobile</dt><dd class="col-7">{{ $donor->phone }}</dd>
                        <dt class="col-5">Place</dt><dd class="col-7">{{ collect([$donor->area, $donor->city, $donor->pin_code])->filter()->implode(', ') }}</dd>
                    </dl>
                    <a href="{{ route('donor.profile') }}" class="btn btn-sm btn-outline-brand"><i class="bi bi-pencil-square me-1"></i>Update my details</a>
                    <a href="{{ route('donor.preferences') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-bell me-1"></i>Notifications</a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
    <script>
        if (window.Chart && document.getElementById('myChart')) {
            var dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
            Chart.defaults.color = dark ? '#dcdce4' : '#444444';
            Chart.defaults.borderColor = dark ? 'rgba(255,255,255,.16)' : 'rgba(0,0,0,.1)';
            new Chart(document.getElementById('myChart'), {
                type: 'bar',
                data: { labels: @json($chartLabels), datasets: [{ label: 'Donations', data: @json($chartData), backgroundColor: '#c1121f', borderRadius: 4 }] },
                options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0, stepSize: 1 } } } }
            });
        }
    </script>
@endpush
