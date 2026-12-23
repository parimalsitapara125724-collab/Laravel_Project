@extends('layouts.app')

@section('title', 'Donors')

@section('content')
    <x-page-header title="Donors" icon="bi-people-fill">
        <a href="{{ route('reports.donors', ['format' => 'csv'] + request()->query()) }}" class="btn btn-outline-brand"><i class="bi bi-download me-1"></i> Export CSV</a>
        <a href="{{ route('donors.create') }}" class="btn btn-brand"><i class="bi bi-person-plus me-1"></i> Register Donor</a>
    </x-page-header>

    {{-- Search + filter (GET form: the values stay in the URL, so pagination keeps them) --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('donors.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label for="search" class="form-label small fw-semibold mb-1">Search</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" id="search" name="search" value="{{ request('search') }}"
                               class="form-control" placeholder="Name, phone number or blood group (e.g. O+)">
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="blood_group_filter" class="form-label small fw-semibold mb-1">Blood group</label>
                    <select id="blood_group_filter" name="blood_group" class="form-select" data-auto-submit>
                        <option value="">All groups</option>
                        @foreach (\App\Models\Donor::BLOOD_GROUPS as $group)
                            <option value="{{ $group }}" @selected(request('blood_group') === $group)>{{ $group }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="approval" class="form-label small fw-semibold mb-1">Status</label>
                    <select id="approval" name="approval" class="form-select" data-auto-submit>
                        <option value="">All</option>
                        @foreach (\App\Models\Donor::APPROVALS as $status)
                            <option value="{{ $status }}" @selected(request('approval') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-brand flex-fill"><i class="bi bi-funnel me-1"></i> Search</button>
                    <a href="{{ route('donors.index') }}" class="btn btn-outline-secondary" title="Reset filters"><i class="bi bi-x-lg"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>All Donors</span>
            <span class="badge text-bg-secondary">{{ $donors->total() }} {{ $donors->total() === 1 ? 'record' : 'records' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>Donor ID</th><th>Name</th><th>Blood Group</th><th>Mobile</th>
                        <th>City</th><th>Last Donation</th><th>Status</th><th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($donors as $donor)
                    <tr>
                        <td>{{ $donors->firstItem() + $loop->index }}</td>
                        <td class="text-muted">{{ $donor->donor_code }}</td>
                        <td class="fw-semibold">{{ $donor->full_name }}</td>
                        <td><span class="badge badge-blood">{{ $donor->blood_group }}</span></td>
                        <td>{{ $donor->phone }}</td>
                        <td>{{ $donor->city }}</td>
                        <td>{{ $donor->last_donation_date?->format('d M Y') ?? '—' }}</td>
                        <td><span class="badge text-bg-{{ $donor->approval_badge }}">{{ ucfirst($donor->approval_status) }}</span></td>
                        <td class="text-end actions">
                            @if ($donor->approval_status === 'pending')
                                <form method="POST" action="{{ route('donors.approve', $donor) }}" class="d-inline">@csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success" title="Approve"><i class="bi bi-check-lg"></i></button>
                                </form>
                                <form method="POST" action="{{ route('donors.reject', $donor) }}" class="d-inline">@csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-warning" title="Reject"><i class="bi bi-x-lg"></i></button>
                                </form>
                            @endif
                            <a href="{{ route('donors.show', $donor) }}" class="btn btn-sm btn-outline-secondary" title="View"><i class="bi bi-eye"></i></a>
                            @if ($donor->approval_status === 'approved')
                                <a href="{{ route('donors.card', $donor) }}" class="btn btn-sm btn-outline-secondary" title="Donor card"><i class="bi bi-person-vcard"></i></a>
                            @endif
                            <a href="{{ route('donors.edit', $donor) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                            @can('delete-records')
                            <x-delete-button :action="route('donors.destroy', $donor)" :name="$donor->full_name" />
                            @endcan
                        </td>
                    </tr>
                @empty
                    <x-empty-state :colspan="9" icon="bi-people"
                        :message="request()->hasAny(['search', 'blood_group', 'approval']) ? 'No donors match your search or filter.' : 'No donors registered yet.'">
                        <div class="mt-2"><a href="{{ route('donors.create') }}" class="btn btn-sm btn-brand">Register the first donor</a></div>
                    </x-empty-state>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($donors->hasPages())
            <div class="card-footer bg-white">{{ $donors->links() }}</div>
        @endif
    </div>
@endsection
