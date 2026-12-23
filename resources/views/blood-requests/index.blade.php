@extends('layouts.app')

@section('title', 'Blood Requests')

@section('content')
    <x-page-header title="Blood Requests" icon="bi-heart-pulse-fill">
        <a href="{{ route('public.blood.request') }}" target="_blank" rel="noopener" class="btn btn-outline-brand"><i class="bi bi-box-arrow-up-right me-1"></i> Public form</a>
        <a href="{{ route('blood-requests.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i> New Request</a>
    </x-page-header>

    @if ($pendingCount > 0)
        <div class="alert alert-warning">
            <i class="bi bi-hourglass-split me-2"></i><strong>{{ $pendingCount }}</strong> {{ $pendingCount === 1 ? 'request is' : 'requests are' }} waiting to be fulfilled.
            Check <a href="{{ route('stock.index') }}" class="alert-link">Blood Stock</a> before you promise blood to anyone.
        </div>
    @endif

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('blood-requests.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label for="search" class="form-label small fw-semibold mb-1">Search</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name, hospital or city">
                    </div>
                </div>
                <div class="col-md-2">
                    <label for="status" class="form-label small fw-semibold mb-1">Status</label>
                    <select id="status" name="status" class="form-select" data-auto-submit>
                        <option value="">All</option>
                        @foreach (\App\Models\BloodRequest::STATUSES as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="blood_group" class="form-label small fw-semibold mb-1">Blood group</label>
                    <select id="blood_group" name="blood_group" class="form-select" data-auto-submit>
                        <option value="">All</option>
                        @foreach (\App\Models\Donor::BLOOD_GROUPS as $group)
                            <option value="{{ $group }}" @selected(request('blood_group') === $group)>{{ $group }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="urgency" class="form-label small fw-semibold mb-1">Urgency</label>
                    <select id="urgency" name="urgency" class="form-select" data-auto-submit>
                        <option value="">All</option>
                        @foreach (\App\Models\BloodRequest::URGENCIES as $urgency)
                            <option value="{{ $urgency }}" @selected(request('urgency') === $urgency)>{{ $urgency }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-brand flex-fill"><i class="bi bi-funnel me-1"></i> Search</button>
                    <a href="{{ route('blood-requests.index') }}" class="btn btn-outline-secondary" title="Reset filters"><i class="bi bi-x-lg"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>All Requests</span>
            <span class="badge text-bg-secondary">{{ $requests->total() }} {{ $requests->total() === 1 ? 'record' : 'records' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr><th>ID</th><th>Requested by</th><th>Group</th><th>Units</th><th>Urgency</th><th>Needed by</th><th>Status</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                @forelse ($requests as $item)
                    <tr>
                        <td class="text-muted">{{ $item->request_code }}</td>
                        <td>
                            <span class="fw-semibold">{{ $item->requester_name }}</span>
                            <span class="badge text-bg-light border">{{ $item->requester_type }}</span>
                            @if ($item->source === 'Public')<span class="badge text-bg-info" title="Sent through the public form">Web</span>@endif
                            <div class="small text-muted">{{ $item->hospital_name ?: $item->patient_name }} &middot; {{ $item->city }}</div>
                        </td>
                        <td><span class="badge badge-blood">{{ $item->blood_group }}</span></td>
                        <td>{{ $item->units_needed }}</td>
                        <td><span class="badge text-bg-{{ $item->urgency_badge }}">{{ $item->urgency }}</span></td>
                        <td class="text-nowrap">
                            {{ $item->required_by->format('d M Y') }}
                            @if ($item->is_overdue)<span class="badge text-bg-danger">Overdue</span>@endif
                        </td>
                        <td><span class="badge text-bg-{{ $item->status_badge }}">{{ $item->status }}</span></td>
                        <td class="text-end actions">
                            <a href="{{ route('blood-requests.show', $item) }}" class="btn btn-sm btn-outline-secondary" title="View"><i class="bi bi-eye"></i></a>
                            @if ($item->is_open)
                                <a href="{{ route('blood-requests.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                            @endif
                            @can('delete-records')
                                <x-delete-button :action="route('blood-requests.destroy', $item)" :name="$item->request_code" />
                            @endcan
                        </td>
                    </tr>
                @empty
                    <x-empty-state :colspan="8" icon="bi-heart-pulse"
                        :message="request()->hasAny(['search', 'status', 'blood_group', 'urgency']) ? 'No requests match your search or filter.' : 'No blood requests yet.'" />
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($requests->hasPages())
            <div class="card-footer bg-white">{{ $requests->links() }}</div>
        @endif
    </div>
@endsection
