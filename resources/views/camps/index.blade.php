@extends('layouts.app')

@section('title', 'Donation Camps')

@section('content')
    <x-page-header title="Donation Camps" icon="bi-calendar2-heart-fill">
        <a href="{{ route('camps.create') }}" class="btn btn-brand"><i class="bi bi-calendar-plus me-1"></i> Create Camp</a>
    </x-page-header>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('camps.index') }}" class="row g-2 align-items-end">
                <div class="col-md-6">
                    <label for="search" class="form-label small fw-semibold mb-1">Search</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" id="search" name="search" value="{{ request('search') }}"
                               class="form-control" placeholder="Camp name or location">
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label small fw-semibold mb-1">Status</label>
                    <select id="status" name="status" class="form-select" data-auto-submit>
                        <option value="">All statuses</option>
                        @foreach (\App\Models\Camp::STATUSES as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-brand flex-fill"><i class="bi bi-funnel me-1"></i> Search</button>
                    <a href="{{ route('camps.index') }}" class="btn btn-outline-secondary" title="Reset filters"><i class="bi bi-x-lg"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>All Camps</span>
            <span class="badge text-bg-secondary">{{ $camps->total() }} {{ $camps->total() === 1 ? 'record' : 'records' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>Camp ID</th><th>Camp Name</th><th>Location</th><th>Date</th>
                        <th>Time</th><th>Donations</th><th>Status</th><th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($camps as $camp)
                    <tr>
                        <td>{{ $camps->firstItem() + $loop->index }}</td>
                        <td class="text-muted">{{ $camp->camp_code }}</td>
                        <td class="fw-semibold">{{ $camp->camp_name }}</td>
                        <td>{{ $camp->location }}</td>
                        <td>{{ $camp->camp_date->format('d M Y') }}</td>
                        <td class="small">{{ $camp->time_range }}</td>
                        <td>{{ $camp->donations_count }}</td>
                        <td><span class="badge text-bg-{{ $camp->status_badge }}">{{ $camp->status }}</span></td>
                        <td class="text-end actions">
                            <a href="{{ route('camps.show', $camp) }}" class="btn btn-sm btn-outline-secondary" title="View"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('camps.edit', $camp) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                            @can('delete-records')
                            <x-delete-button :action="route('camps.destroy', $camp)" :name="$camp->camp_name" />
                            @endcan
                        </td>
                    </tr>
                @empty
                    <x-empty-state :colspan="9" icon="bi-calendar-x"
                        :message="request()->hasAny(['search', 'status']) ? 'No camps match your search or filter.' : 'No donation camps created yet.'">
                        <div class="mt-2"><a href="{{ route('camps.create') }}" class="btn btn-sm btn-brand">Create the first camp</a></div>
                    </x-empty-state>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($camps->hasPages())
            <div class="card-footer bg-white">{{ $camps->links() }}</div>
        @endif
    </div>
@endsection
