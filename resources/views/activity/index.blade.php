@extends('layouts.app')

@section('title', 'Activity Log')

@section('content')
    <x-page-header title="Activity Log" icon="bi-clock-history" />

    <div class="alert alert-info small">
        <i class="bi bi-shield-check me-1"></i>
        Every add, change, delete, approval, sign-in and data export is recorded here with the person, time and IP address.
        Log lines can be read but never edited or deleted from the portal.
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('activity.index') }}" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label for="action" class="form-label small fw-semibold mb-1">Action</label>
                    <select id="action" name="action" class="form-select" data-auto-submit>
                        <option value="">All</option>
                        @foreach ($actions as $action)
                            <option value="{{ $action }}" @selected(request('action') === $action)>{{ ucfirst(str_replace('_', ' ', $action)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="subject_type" class="form-label small fw-semibold mb-1">Record type</label>
                    <select id="subject_type" name="subject_type" class="form-select" data-auto-submit>
                        <option value="">All</option>
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject }}" @selected(request('subject_type') === $subject)>{{ $subject }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="user" class="form-label small fw-semibold mb-1">Person</label>
                    <input type="text" id="user" name="user" value="{{ request('user') }}" class="form-control" placeholder="Name">
                </div>
                <div class="col-md-2">
                    <label for="from" class="form-label small fw-semibold mb-1">From</label>
                    <input type="date" id="from" name="from" value="{{ request('from') }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <label for="to" class="form-label small fw-semibold mb-1">To</label>
                    <input type="date" id="to" name="to" value="{{ request('to') }}" class="form-control">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-brand flex-fill"><i class="bi bi-funnel me-1"></i> Filter</button>
                    <a href="{{ route('activity.index') }}" class="btn btn-outline-secondary" title="Reset filters"><i class="bi bi-x-lg"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Recorded activity</span>
            <span class="badge text-bg-secondary">{{ $logs->total() }} of {{ $total }}</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>When</th><th>Who</th><th>Action</th><th>Record</th><th>Details</th><th>IP address</th></tr></thead>
                <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="text-nowrap">{{ $log->created_at->format('d M Y') }}<div class="small text-muted">{{ $log->created_at->format('h:i:s A') }}</div></td>
                        <td>{{ $log->user_name }}</td>
                        <td><span class="badge text-bg-{{ $log->action_badge }}">{{ $log->action_label }}</span></td>
                        <td>
                            @if ($log->subject_type)<span class="small text-muted">{{ $log->subject_type }}</span><br>@endif
                            {{ $log->subject_label }}
                        </td>
                        <td class="small">
                            @if ($log->changes)
                                @foreach ($log->changes as $field => $change)
                                    <div><strong>{{ str_replace('_', ' ', $field) }}:</strong>
                                        <span class="text-decoration-line-through text-muted">{{ $change['old'] ?? 'empty' }}</span>
                                        <i class="bi bi-arrow-right-short"></i> {{ $change['new'] ?? 'empty' }}</div>
                                @endforeach
                            @else
                                <span class="text-muted">&mdash;</span>
                            @endif
                        </td>
                        <td class="text-nowrap small">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <x-empty-state :colspan="6" icon="bi-clock-history"
                        :message="request()->hasAny(['action', 'subject_type', 'user', 'from', 'to']) ? 'No activity matches these filters.' : 'Nothing has been recorded yet.'" />
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($logs->hasPages())
            <div class="card-footer bg-white">{{ $logs->links() }}</div>
        @endif
    </div>
@endsection
