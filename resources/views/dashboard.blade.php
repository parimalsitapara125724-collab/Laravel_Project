@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <x-page-header title="Dashboard" icon="bi-speedometer2">
        <a href="{{ route('donors.create') }}" class="btn btn-brand"><i class="bi bi-person-plus me-1"></i> Add Donor</a>
        <a href="{{ route('camps.create') }}" class="btn btn-outline-brand"><i class="bi bi-calendar-plus me-1"></i> Add Camp</a>
        <a href="{{ route('donations.create') }}" class="btn btn-outline-brand"><i class="bi bi-clipboard-plus me-1"></i> Add Donation</a>
    </x-page-header>

    @if ($pendingApprovals > 0 || $dueReminders > 0 || $openRequests > 0)
        <div class="row g-3 mb-4">
            @if ($openRequests > 0)
                <div class="col-md-4">
                    <a href="{{ route('blood-requests.index', ['status' => 'Pending']) }}" class="alert {{ $criticalRequests > 0 ? 'alert-danger' : 'alert-warning' }} d-flex align-items-center gap-2 mb-0 text-decoration-none">
                        <i class="bi bi-heart-pulse-fill fs-4"></i>
                        <span><strong>{{ $openRequests }}</strong> blood {{ $openRequests === 1 ? 'request is' : 'requests are' }} open @if ($criticalRequests > 0) ({{ $criticalRequests }} critical)@endif</span>
                    </a>
                </div>
            @endif
            @if ($pendingApprovals > 0)
                <div class="col-md-4">
                    <a href="{{ route('donors.index', ['approval' => 'pending']) }}" class="alert alert-warning d-flex align-items-center gap-2 mb-0 text-decoration-none">
                        <i class="bi bi-person-exclamation fs-4"></i>
                        <span><strong>{{ $pendingApprovals }}</strong> donor {{ $pendingApprovals === 1 ? 'registration is' : 'registrations are' }} waiting for approval</span>
                    </a>
                </div>
            @endif
            @if ($dueReminders > 0)
                <div class="col-md-4">
                    <a href="{{ route('reminders.index') }}" class="alert alert-info d-flex align-items-center gap-2 mb-0 text-decoration-none">
                        <i class="bi bi-bell-fill fs-4"></i>
                        <span><strong>{{ $dueReminders }}</strong> {{ $dueReminders === 1 ? 'donor is' : 'donors are' }} due for a reminder</span>
                    </a>
                </div>
            @endif
        </div>
    @endif

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                <div><div class="stat-value">{{ $stats['donors'] }}</div><div class="text-muted small">Registered Donors</div></div>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card dark shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-calendar2-heart-fill"></i></div>
                <div><div class="stat-value">{{ $stats['camps'] }}</div><div class="text-muted small">Donation Camps</div></div>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-clipboard2-pulse-fill"></i></div>
                <div><div class="stat-value">{{ $stats['donations'] }}</div><div class="text-muted small">Donation Records</div></div>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card slate shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon"><i class="bi bi-droplet-half"></i></div>
                <div>
                    <div class="stat-value">{{ $stats['groups'] }}<small class="fs-6 text-muted"> / {{ count(\App\Models\Donor::BLOOD_GROUPS) }}</small></div>
                    <div class="text-muted small">Blood Groups Available</div>
                </div>
            </div></div>
        </div>
    </div>

    {{-- Smart features overview --}}
    <div class="d-flex align-items-center justify-content-between mb-2">
        <h2 class="h6 text-uppercase text-muted mb-0"><i class="bi bi-stars me-1"></i>Smart features</h2>
    </div>
    <div class="row g-3 mb-4">
        @php
            $smartCards = [
                ['Matching donors', $smart['matching'], 'of ' . $smart['donors'] . ' approved are eligible now', 'bi-person-check-fill', route('matching.index')],
                ['Active emergency requests', $smart['active_alerts'], 'waiting for donors', 'bi-exclamation-triangle-fill', route('emergency-alerts.index')],
                ['Upcoming blood camps', $smart['upcoming_camps'], 'open for registration', 'bi-geo-alt-fill', route('camp-locations.index')],
                ['Verified donations', $smart['verified_donations'], 'cleared by medical staff', 'bi-clipboard2-check-fill', route('donations.index', ['screening_status' => 'cleared'])],
                ['Certificates generated', $smart['certificates'], 'valid certificates', 'bi-patch-check-fill', route('certificates.index')],
                ['Donor logins', $smart['donor_logins'], 'donors with a dashboard', 'bi-person-badge-fill', route('donor-accounts.index')],
            ];
        @endphp
        @foreach ($smartCards as [$label, $value, $hint, $icon, $url])
            <div class="col-sm-6 col-xl-4">
                <a href="{{ $url }}" class="card stat-card shadow-sm h-100 text-decoration-none"><div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi {{ $icon }}"></i></div>
                    <div><div class="stat-value">{{ $value }}</div><div class="small fw-semibold text-body">{{ $label }}</div><div class="text-muted small">{{ $hint }}</div></div>
                </div></a>
            </div>
        @endforeach
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-semibold"><i class="bi bi-trophy-fill me-1 text-warning"></i>Top donor achievements</div>
                <div class="card-body">
                    @forelse ($topBadges as $badge)
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi {{ $badge->icon }} fs-5"></i>
                            <span class="flex-fill">{{ $badge->name }} <small class="text-muted">({{ $badge->min_donations }}+ donations)</small></span>
                            <span class="badge text-bg-secondary">{{ $badge->achievements_count }} donor(s)</span>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No badges defined yet.</p>
                    @endforelse
                    @if ($recentAchievements->isNotEmpty())
                        <hr>
                        <div class="small text-muted mb-1">Latest awards</div>
                        @foreach ($recentAchievements as $a)
                            <div class="small">{{ $a->donor?->full_name }} earned <strong>{{ $a->reward?->name }}</strong> <span class="text-muted">{{ $a->awarded_at?->diffForHumans() }}</span></div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-semibold"><i class="bi bi-exclamation-triangle-fill me-1 text-danger"></i>Active emergency requests</div>
                <div class="card-body">
                    @forelse ($activeAlerts as $alert)
                        <a href="{{ route('emergency-alerts.show', $alert) }}" class="d-flex align-items-center gap-2 mb-2 text-decoration-none text-body">
                            <span class="badge text-bg-{{ $alert->urgency_badge }}">{{ $alert->blood_group }}</span>
                            <span class="flex-fill">{{ $alert->hospital_name }}, {{ $alert->city }}</span>
                            <span class="badge text-bg-{{ $alert->status_badge }}">{{ $alert->status }}</span>
                        </a>
                    @empty
                        <p class="text-muted mb-2">No active emergency request.</p>
                    @endforelse
                    <a href="{{ route('emergency-alerts.create') }}" class="btn btn-sm btn-brand mt-2"><i class="bi bi-plus-lg me-1"></i>New emergency alert</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Recent donors --}}
        <div class="col-xl-7">
            <div class="card shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-person-lines-fill me-2 text-danger"></i>Recent Donor Registrations</span>
                    <a href="{{ route('donors.index') }}" class="small">View all</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>#</th><th>Name</th><th>Group</th><th>City</th><th>Registered</th></tr></thead>
                        <tbody>
                        @forelse ($recentDonors as $donor)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><a href="{{ route('donors.show', $donor) }}" class="text-decoration-none fw-semibold">{{ $donor->full_name }}</a></td>
                                <td><span class="badge badge-blood">{{ $donor->blood_group }}</span></td>
                                <td>{{ $donor->city }}</td>
                                <td>{{ $donor->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <x-empty-state :colspan="5" message="No donors registered yet." />
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Upcoming camps --}}
        <div class="col-xl-5">
            <div class="card shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-calendar-event me-2 text-danger"></i>Upcoming Donation Camps</span>
                    <a href="{{ route('camps.index', ['status' => 'Upcoming']) }}" class="small">View all</a>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse ($upcomingCamps as $camp)
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('camps.show', $camp) }}" class="fw-semibold text-decoration-none">{{ $camp->camp_name }}</a>
                                <span class="badge text-bg-danger">{{ $camp->camp_date->format('d M') }}</span>
                            </div>
                            <div class="small text-muted">
                                <i class="bi bi-geo-alt"></i> {{ $camp->location }}
                                &middot; <i class="bi bi-clock"></i> {{ $camp->time_range }}
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-4">
                            <i class="bi bi-calendar-x fs-2 d-block"></i> No upcoming camps scheduled.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- Charts --}}
        <div class="col-xl-7">
            <div class="card shadow-sm h-100">
                <div class="card-header"><i class="bi bi-graph-up-arrow me-2 text-danger"></i>Donations per Month <span class="text-muted fw-normal small">(last 6 months)</span></div>
                <div class="card-body"><div style="position:relative;height:280px"><canvas id="donationsChart"></canvas></div></div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card shadow-sm h-100">
                <div class="card-header"><i class="bi bi-pie-chart-fill me-2 text-danger"></i>Donors by Blood Group</div>
                <div class="card-body"><div style="position:relative;height:280px"><canvas id="groupsChart"></canvas></div></div>
            </div>
        </div>

        {{-- Units per blood group (cleared donations only) --}}
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header"><i class="bi bi-droplet-fill me-2 text-danger"></i>Units Collected by Blood Group
                    <span class="text-muted fw-normal small">(only donations cleared by medical screening)</span>
                </div>
                <div class="card-body">
                    @php($maxUnits = max(1, (int) $groupUnits->max()))
                    <div class="row g-3">
                        @foreach (\App\Models\Donor::BLOOD_GROUPS as $group)
                            @php($units = (int) ($groupUnits[$group] ?? 0))
                            <div class="col-6 col-md-3">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="badge badge-blood">{{ $group }}</span>
                                    <span class="fw-semibold">{{ $units }} {{ $units === 1 ? 'unit' : 'units' }}</span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-danger" role="progressbar" style="width: {{ round($units / $maxUnits * 100) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
    <script>
        if (window.Chart) {
            // Chart text and grid follow the light / dark switch.
            var chartTheme = function () {
                var dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
                Chart.defaults.color = dark ? '#dcdce4' : '#444444';
                Chart.defaults.borderColor = dark ? 'rgba(255,255,255,.16)' : 'rgba(0,0,0,.1)';
            };
            chartTheme();
            var charts = [];

            charts.push(new Chart(document.getElementById('donationsChart'), {
                type: 'line',
                data: {
                    labels: @json($chartMonths),
                    datasets: [{
                        label: 'Donations',
                        data: @json($chartCounts),
                        borderColor: '#c1121f', backgroundColor: 'rgba(193,18,31,.18)',
                        fill: true, tension: .35, pointRadius: 5, pointBackgroundColor: '#c1121f'
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            }));

            charts.push(new Chart(document.getElementById('groupsChart'), {
                type: 'doughnut',
                data: {
                    labels: @json($groupLabels),
                    datasets: [{
                        data: @json($groupCounts),
                        backgroundColor: ['#c1121f', '#e5383b', '#7f0d17', '#ff758f', '#495057', '#adb5bd', '#f4a261', '#2a9d8f'],
                        borderColor: '#fff', borderWidth: 2
                    }]
                },
                options: { maintainAspectRatio: false, plugins: { legend: { position: 'right' } } }
            }));

            new MutationObserver(function () {
                chartTheme();
                charts.forEach(function (c) { c.update(); });
            }).observe(document.documentElement, { attributes: true, attributeFilter: ['data-bs-theme'] });
        }
    </script>
@endpush
