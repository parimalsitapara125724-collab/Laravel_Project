@extends('layouts.donor')

@section('title', 'Rewards & Badges')

@section('content')
    <x-page-header title="Rewards &amp; Badges" icon="bi-trophy-fill" />

    <div class="alert alert-info small">
        <i class="bi bi-shield-check me-1"></i><strong>Safe by design.</strong> A donation counts towards badges only after the medical staff verified it,
        and only when at least <strong>{{ $gap }} days</strong> passed since the previous counted donation. Badges never reward donating more often than is considered safe.
        @if ($countingFrom && $countingFrom->isFuture()) Your next donation will count from <strong>{{ $countingFrom->format('d M Y') }}</strong>.@endif
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3"><div class="card stat-card shadow-sm"><div class="card-body">
            <div class="stat-value">{{ $donor->qualified_donations }}</div><div class="text-muted small">Counted donations</div></div></div></div>
        <div class="col-6 col-md-3"><div class="card stat-card dark shadow-sm"><div class="card-body">
            <div class="stat-value">{{ $donor->reward_points }}</div><div class="text-muted small">Reward points</div></div></div></div>
        <div class="col-6 col-md-3"><div class="card stat-card slate shadow-sm"><div class="card-body">
            <div class="stat-value">{{ $earned->count() }}<small class="fs-6 text-muted"> / {{ $rewards->count() }}</small></div><div class="text-muted small">Badges earned</div></div></div></div>
        <div class="col-6 col-md-3"><div class="card stat-card shadow-sm"><div class="card-body">
            <div class="stat-value">{{ $rank ? '#' . $rank : '—' }}</div>
            <div class="text-muted small">{{ $donor->show_on_leaderboard ? 'Leaderboard rank' : 'Leaderboard is off' }}</div></div></div></div>
    </div>

    @if ($milestone)
        <div class="card shadow-sm mb-4"><div class="card-body">
            <div class="d-flex justify-content-between mb-1">
                <span>Next badge: <strong>{{ $milestone['reward']->name }}</strong></span>
                <span class="text-muted small">{{ $milestone['remaining'] }} more verified {{ $milestone['remaining'] === 1 ? 'donation' : 'donations' }}</span>
            </div>
            <div class="progress" style="height:10px"><div class="progress-bar bg-danger" style="width: {{ $milestone['percent'] }}%"></div></div>
        </div></div>
    @endif

    <h2 class="h5 page-title mb-3"><i class="bi bi-award me-2"></i>All badges</h2>
    <div class="row g-3 mb-4">
        @foreach ($rewards as $reward)
            @php($got = $earned->get($reward->id))
            <div class="col-6 col-md-4 col-xl">
                <div class="card award-card {{ $got ? '' : 'locked' }} shadow-sm h-100 text-center">
                    <div class="card-body">
                        <span class="award-badge tier-{{ $reward->tier }} mx-auto mb-2"><i class="bi {{ $reward->icon }}"></i></span>
                        <div class="fw-semibold">{{ $reward->name }}</div>
                        <div class="small text-muted mb-2">{{ $reward->min_donations }} verified {{ $reward->min_donations === 1 ? 'donation' : 'donations' }}</div>
                        @if ($got)
                            <span class="badge text-bg-success"><i class="bi bi-check-lg"></i> Earned {{ $got->awarded_at->format('d M Y') }}</span>
                        @else
                            <span class="badge text-bg-secondary"><i class="bi bi-lock-fill"></i> Locked</span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header"><i class="bi bi-list-ol text-danger me-2"></i>Leaderboard <span class="text-muted small fw-normal">(names are shortened)</span></div>
                <ul class="list-group list-group-flush">
                    @forelse ($leaderboard as $i => $row)
                        <li class="list-group-item d-flex align-items-center gap-3 {{ $row->id === $donor->id ? 'fw-bold' : '' }}">
                            <span class="leader-rank {{ $i < 3 ? 'top' : '' }}">{{ $i + 1 }}</span>
                            <div class="flex-fill">{{ $row->id === $donor->id ? $row->full_name . ' (you)' : \App\Models\Donor::maskName($row->full_name) }}
                                <div class="small text-muted fw-normal">{{ $row->city }}</div></div>
                            <div class="text-end"><div>{{ $row->qualified_donations }} donations</div><div class="small text-muted fw-normal">{{ $row->reward_points }} pts</div></div>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-4">No donor is on the leaderboard yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header"><i class="bi bi-clock-history text-danger me-2"></i>My achievement history</div>
                <ul class="list-group list-group-flush">
                    @forelse ($earned->sortByDesc('awarded_at') as $a)
                        <li class="list-group-item d-flex align-items-center gap-3">
                            <span class="award-badge sm tier-{{ $a->reward?->tier ?? 'red' }}"><i class="bi {{ $a->reward?->icon ?? 'bi-award-fill' }}"></i></span>
                            <div class="flex-fill"><div class="fw-semibold">{{ $a->reward?->name }}</div>
                                <div class="small text-muted">Reached with {{ $a->donations_at_award }} counted {{ $a->donations_at_award === 1 ? 'donation' : 'donations' }}</div></div>
                            <div class="small text-muted">{{ $a->awarded_at->format('d M Y') }}</div>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-4">Your first badge comes with your first verified donation.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
