@extends('layouts.app')

@section('title', 'Emergency Alerts')

@section('content')
    <x-page-header title="Emergency Blood Alerts" icon="bi-exclamation-triangle-fill">
        <a href="{{ route('emergency-alerts.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i> New Alert</a>
    </x-page-header>

    <div class="row g-3 mb-3">
        @foreach (\App\Models\EmergencyAlert::STATUSES as $status)
            <div class="col-6 col-md">
                <a href="{{ route('emergency-alerts.index', ['status' => $status]) }}" class="text-decoration-none">
                    <div class="card shadow-sm h-100 {{ request('status') === $status ? 'border border-danger' : '' }}"><div class="card-body py-2 text-center">
                        <div class="fs-4 fw-bold">{{ $counts[$status] ?? 0 }}</div>
                        <div class="small text-muted">{{ $status }}</div>
                    </div></div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="card shadow-sm mb-3"><div class="card-body">
        <form method="GET" action="{{ route('emergency-alerts.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label for="search" class="form-label small fw-semibold mb-1">Search</label>
                <div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Hospital, patient, city or contact"></div>
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label small fw-semibold mb-1">Status</label>
                <select id="status" name="status" class="form-select" data-auto-submit>
                    <option value="">All</option>
                    @foreach (\App\Models\EmergencyAlert::STATUSES as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-brand flex-fill"><i class="bi bi-funnel me-1"></i> Search</button>
                <a href="{{ route('emergency-alerts.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div></div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Alert</th><th>Group</th><th>Units</th><th>Hospital / place</th><th>Urgency</th><th>Status</th><th>Notified</th><th>Said yes</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse ($alerts as $alert)
                    <tr>
                        <td class="text-muted">{{ $alert->alert_code }}<div class="small">{{ $alert->created_at->format('d M, h:i A') }}</div></td>
                        <td><span class="badge badge-blood">{{ $alert->blood_group }}</span></td>
                        <td>{{ $alert->units_required }}</td>
                        <td class="fw-semibold">{{ $alert->hospital_name }}<div class="small text-muted fw-normal">{{ $alert->city }}</div></td>
                        <td><span class="badge text-bg-{{ $alert->urgency_badge }}">{{ $alert->urgency }}</span></td>
                        <td><span class="badge text-bg-{{ $alert->status_badge }}">{{ $alert->status }}</span></td>
                        <td>{{ $alert->responses_count }}</td>
                        <td>{{ $alert->accepted_count }}</td>
                        <td class="text-end actions">
                            <a href="{{ route('emergency-alerts.show', $alert) }}" class="btn btn-sm btn-outline-secondary" title="View"><i class="bi bi-eye"></i></a>
                            @if ($alert->is_active)
                                <a href="{{ route('emergency-alerts.edit', $alert) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                            @endif
                            @can('delete-records')
                                <x-delete-button :action="route('emergency-alerts.destroy', $alert)" :name="$alert->alert_code" />
                            @endcan
                        </td>
                    </tr>
                @empty
                    <x-empty-state :colspan="9" icon="bi-shield-check" message="No emergency alerts found." />
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($alerts->hasPages())<div class="card-footer">{{ $alerts->links() }}</div>@endif
    </div>
@endsection
