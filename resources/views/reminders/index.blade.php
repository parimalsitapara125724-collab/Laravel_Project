@extends('layouts.app')

@section('title', 'Donor Reminders')

@section('content')
    <x-page-header title="Donor Reminders" icon="bi-bell-fill">
        <a href="{{ route('stock.index') }}" class="btn btn-outline-brand"><i class="bi bi-droplet-half me-1"></i> Blood Stock</a>
    </x-page-header>

    <div class="alert alert-warning">
        <i class="bi bi-info-circle-fill me-1"></i>
        These donors last gave blood at least <strong>3 months ago (men)</strong> or <strong>4 months ago (women)</strong>.
        This is a <strong>contact list only</strong> &mdash; the medical staff at the screening desk decide whether anyone may donate.
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('reminders.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label for="blood_group" class="form-label small fw-semibold mb-1">Blood group</label>
                    <select id="blood_group" name="blood_group" class="form-select" data-auto-submit>
                        <option value="">All groups</option>
                        @foreach (\App\Models\Donor::BLOOD_GROUPS as $group)
                            <option value="{{ $group }}" @selected(request('blood_group') === $group)>{{ $group }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('reminders.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Donors to contact</span>
            <span class="badge text-bg-danger">{{ $totalDue }} in total</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr><th>#</th><th>Donor</th><th>Group</th><th>Last donation</th><th>Days since</th><th>Usual gap ended</th><th class="text-end">Contact</th></tr>
                </thead>
                <tbody>
                @forelse ($donors as $donor)
                    <tr>
                        <td>{{ $donors->firstItem() + $loop->index }}</td>
                        <td>
                            <a href="{{ route('donors.show', $donor) }}" class="fw-semibold text-decoration-none">{{ $donor->full_name }}</a>
                            <div class="small text-muted">{{ $donor->city }}</div>
                        </td>
                        <td><span class="badge badge-blood">{{ $donor->blood_group }}</span></td>
                        <td>{{ $donor->last_donation_date->format('d M Y') }}</td>
                        <td>{{ $donor->last_donation_date->diffInDays(today()) }} days</td>
                        <td>{{ $donor->guideline_next_date->format('d M Y') }}</td>
                        <td class="text-end actions">
                            <a href="tel:{{ $donor->phone }}" class="btn btn-sm btn-outline-brand" title="Call {{ $donor->phone }}"><i class="bi bi-telephone"></i> {{ $donor->phone }}</a>
                            <a href="mailto:{{ $donor->email }}" class="btn btn-sm btn-outline-secondary" title="Email"><i class="bi bi-envelope"></i></a>
                        </td>
                    </tr>
                @empty
                    <x-empty-state :colspan="7" icon="bi-bell-slash"
                        :message="request()->filled('blood_group') ? 'No donors to remind for this blood group.' : 'No donors are due for a reminder right now.'" />
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($donors->hasPages())
            <div class="card-footer">{{ $donors->links() }}</div>
        @endif
    </div>
@endsection
