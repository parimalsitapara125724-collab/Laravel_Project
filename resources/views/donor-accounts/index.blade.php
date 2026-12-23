@extends('layouts.app')

@section('title', 'Donor Dashboards')

@section('content')
    <x-page-header title="Donor Dashboard Management" icon="bi-person-badge-fill" />

    @if (session('credentials'))
        @php($cred = session('credentials'))
        <div class="alert alert-warning border-warning">
            <div class="fw-semibold mb-1"><i class="bi bi-key-fill me-1"></i>Login details for {{ $cred['name'] }} &mdash; shown only once</div>
            <div>E-mail: <code>{{ $cred['email'] }}</code> &nbsp; Temporary password: <code class="fs-6 user-select-all">{{ $cred['password'] }}</code></div>
            <div class="small text-muted mt-1">Give these details to the donor privately. They should change the password after the first login (My Profile).</div>
        </div>
    @endif

    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-2"><div class="card stat-card shadow-sm"><div class="card-body py-2"><div class="stat-value">{{ $stats['with_login'] }}</div><div class="text-muted small">With a login</div></div></div></div>
        <div class="col-6 col-lg-2"><div class="card stat-card dark shadow-sm"><div class="card-body py-2"><div class="stat-value">{{ $stats['without_login'] }}</div><div class="text-muted small">Approved, no login</div></div></div></div>
        <div class="col-6 col-lg-2"><div class="card stat-card slate shadow-sm"><div class="card-body py-2"><div class="stat-value">{{ $stats['switched_off'] }}</div><div class="text-muted small">Logins off</div></div></div></div>
        <div class="col-6 col-lg-2"><div class="card stat-card shadow-sm"><div class="card-body py-2"><div class="stat-value">{{ $stats['hidden_contact'] }}</div><div class="text-muted small">Phone hidden</div></div></div></div>
        <div class="col-6 col-lg-2"><div class="card stat-card dark shadow-sm"><div class="card-body py-2"><div class="stat-value">{{ $stats['email_off'] }}</div><div class="text-muted small">Emergency e-mail off</div></div></div></div>
        <div class="col-6 col-lg-2"><div class="card stat-card slate shadow-sm"><div class="card-body py-2"><div class="stat-value">{{ $stats['leaderboard_off'] }}</div><div class="text-muted small">Not on leaderboard</div></div></div></div>
    </div>

    <div class="card shadow-sm mb-3"><div class="card-body">
        <form method="GET" action="{{ route('donor-accounts.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label for="search" class="form-label small fw-semibold mb-1">Search</label>
                <div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name, phone or blood group"></div>
            </div>
            <div class="col-md-4">
                <label for="login" class="form-label small fw-semibold mb-1">Login</label>
                <select id="login" name="login" class="form-select" data-auto-submit>
                    <option value="">All donors</option>
                    <option value="with" @selected(request('login') === 'with')>Has a login</option>
                    <option value="without" @selected(request('login') === 'without')>Approved, no login yet</option>
                    <option value="off" @selected(request('login') === 'off')>Login switched off</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-brand flex-fill"><i class="bi bi-funnel me-1"></i> Search</button>
                <a href="{{ route('donor-accounts.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div></div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Donor</th><th>Group</th><th>Status</th><th>Login</th><th>Privacy / notifications</th><th>Rewards</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse ($donors as $donor)
                    <tr>
                        <td class="fw-semibold"><a href="{{ route('donors.show', $donor) }}" class="text-decoration-none">{{ $donor->full_name }}</a>
                            <div class="small text-muted fw-normal">{{ $donor->email }}</div></td>
                        <td><span class="badge badge-blood">{{ $donor->blood_group }}</span></td>
                        <td><span class="badge text-bg-{{ $donor->approval_badge }}">{{ ucfirst($donor->approval_status) }}</span></td>
                        <td>
                            @if ($donor->user)
                                <span class="badge text-bg-{{ $donor->user->is_active ? 'success' : 'secondary' }}">{{ $donor->user->is_active ? 'Active' : 'Switched off' }}</span>
                            @else
                                <span class="badge text-bg-light border text-muted">No login</span>
                            @endif
                        </td>
                        <td class="small">
                            <i class="bi bi-telephone{{ $donor->share_contact ? '' : '-x' }}" title="Phone {{ $donor->share_contact ? 'visible to staff' : 'hidden' }}"></i>
                            <i class="bi bi-envelope{{ $donor->notify_emergency ? '-check' : '-slash' }}" title="Emergency e-mails {{ $donor->notify_emergency ? 'on' : 'off' }}"></i>
                            <i class="bi bi-{{ $donor->show_on_leaderboard ? 'eye' : 'eye-slash' }}" title="Leaderboard {{ $donor->show_on_leaderboard ? 'on' : 'off' }}"></i>
                        </td>
                        <td class="small">{{ $donor->qualified_donations }} counted &middot; {{ $donor->reward_points }} pts</td>
                        <td class="text-end actions">
                            @can('manage-donor-accounts')
                                @if (! $donor->user && $donor->approval_status === 'approved')
                                    <form method="POST" action="{{ route('donor-accounts.store', $donor) }}" class="d-inline" onsubmit="return confirm('Create a login for {{ addslashes($donor->full_name) }}?');">
                                        @csrf <button type="submit" class="btn btn-sm btn-brand"><i class="bi bi-person-plus me-1"></i>Create login</button>
                                    </form>
                                @elseif ($donor->user)
                                    <form method="POST" action="{{ route('donor-accounts.reset', $donor) }}" class="d-inline" onsubmit="return confirm('Create a new temporary password for this donor?');">
                                        @csrf @method('PATCH') <button type="submit" class="btn btn-sm btn-outline-primary" title="New temporary password"><i class="bi bi-key"></i></button>
                                    </form>
                                    <form method="POST" action="{{ route('donor-accounts.toggle', $donor) }}" class="d-inline" onsubmit="return confirm('{{ $donor->user->is_active ? 'Switch this login off?' : 'Switch this login on?' }}');">
                                        @csrf @method('PATCH') <button type="submit" class="btn btn-sm btn-outline-{{ $donor->user->is_active ? 'danger' : 'success' }}" title="{{ $donor->user->is_active ? 'Switch off' : 'Switch on' }}"><i class="bi bi-power"></i></button>
                                    </form>
                                @endif
                            @else
                                <span class="small text-muted">View only</span>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <x-empty-state :colspan="7" icon="bi-person-x" message="No donors found." />
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($donors->hasPages())<div class="card-footer">{{ $donors->links() }}</div>@endif
    </div>
@endsection
