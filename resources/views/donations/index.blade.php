@extends('layouts.app')

@section('title', 'Donation Records')

@section('content')
    <x-page-header title="Donation Records" icon="bi-clipboard2-pulse-fill">
        <a href="{{ route('reports.donations', ['format' => 'csv'] + request()->query()) }}" class="btn btn-outline-brand"><i class="bi bi-download me-1"></i> Export CSV</a>
        <a href="{{ route('donations.create') }}" class="btn btn-brand"><i class="bi bi-clipboard-plus me-1"></i> Add Donation</a>
    </x-page-header>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('donations.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label for="search" class="form-label small fw-semibold mb-1">Donor name</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" id="search" name="search" value="{{ request('search') }}"
                               class="form-control" placeholder="Search by donor name">
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="date" class="form-label small fw-semibold mb-1">Donation date</label>
                    <input type="date" id="date" name="date" value="{{ request('date') }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <label for="screening_status" class="form-label small fw-semibold mb-1">Screening</label>
                    <select id="screening_status" name="screening_status" class="form-select" data-auto-submit>
                        <option value="">All</option>
                        @foreach (\App\Models\Donation::SCREENING_STATUSES as $value => $label)
                            <option value="{{ $value }}" @selected(request('screening_status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-brand flex-fill"><i class="bi bi-funnel me-1"></i> Search</button>
                    <a href="{{ route('donations.index') }}" class="btn btn-outline-secondary" title="Reset filters"><i class="bi bi-x-lg"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>Donation History</span>
            <span>
                <span class="badge text-bg-danger">Total donations: {{ $totalDonations }}</span>
                @if ($donations->total() !== $totalDonations)
                    <span class="badge text-bg-secondary">Matching filter: {{ $donations->total() }}</span>
                @endif
            </span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>Donation ID</th><th>Donor</th><th>Camp</th><th>Date</th>
                        <th>Group</th><th>Units</th><th>Screening</th><th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($donations as $donation)
                    <tr>
                        <td>{{ $donations->firstItem() + $loop->index }}</td>
                        <td class="text-muted">{{ $donation->donation_code }}</td>
                        <td class="fw-semibold">{{ $donation->donor->full_name }}</td>
                        <td>{{ $donation->camp->camp_name }}</td>
                        <td>{{ $donation->donation_date->format('d M Y') }}</td>
                        <td><span class="badge badge-blood">{{ $donation->blood_group }}</span></td>
                        <td>{{ $donation->units_collected }}</td>
                        <td><span class="badge text-bg-{{ $donation->screening_badge }}">{{ $donation->screening_label }}</span></td>
                        <td class="text-end actions">
                            <a href="{{ route('donations.show', $donation) }}" class="btn btn-sm btn-outline-secondary" title="View"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('donations.edit', $donation) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                            @can('delete-records')
                            <x-delete-button :action="route('donations.destroy', $donation)" :name="$donation->donation_code . ' (' . $donation->donor->full_name . ')'" />
                            @endcan
                        </td>
                    </tr>
                @empty
                    <x-empty-state :colspan="9" icon="bi-clipboard2-x"
                        :message="request()->hasAny(['search', 'date', 'screening_status']) ? 'No donation records match your search or filter.' : 'No donation records yet.'">
                        <div class="mt-2"><a href="{{ route('donations.create') }}" class="btn btn-sm btn-brand">Add the first donation</a></div>
                    </x-empty-state>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($donations->hasPages())
            <div class="card-footer bg-white">{{ $donations->links() }}</div>
        @endif
    </div>
@endsection
