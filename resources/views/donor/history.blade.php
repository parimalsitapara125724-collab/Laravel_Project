@extends('layouts.donor')

@section('title', 'Donation History')

@section('content')
    <x-page-header title="My Donation History" icon="bi-clock-history">
        <a href="{{ route('donor.certificates') }}" class="btn btn-outline-brand"><i class="bi bi-patch-check me-1"></i> My certificates</a>
    </x-page-header>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4"><div class="card stat-card shadow-sm"><div class="card-body d-flex align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-clipboard2-pulse-fill"></i></div>
            <div><div class="stat-value">{{ $donations->total() }}</div><div class="text-muted small">Donation records</div></div>
        </div></div></div>
        <div class="col-6 col-md-4"><div class="card stat-card dark shadow-sm"><div class="card-body d-flex align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
            <div><div class="stat-value">{{ $verified }}</div><div class="text-muted small">Verified</div></div>
        </div></div></div>
        <div class="col-12 col-md-4"><div class="card stat-card slate shadow-sm"><div class="card-body d-flex align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-droplet-half"></i></div>
            <div><div class="stat-value">{{ $units }}</div><div class="text-muted small">Units donated (verified)</div></div>
        </div></div></div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>ID</th><th>Date</th><th>Camp</th><th>Group</th><th>Units</th><th>Screening</th><th>Certificate</th></tr></thead>
                <tbody>
                @forelse ($donations as $donation)
                    <tr>
                        <td>{{ $donation->donation_code }}</td>
                        <td>{{ $donation->donation_date->format('d M Y') }}</td>
                        <td>{{ $donation->camp?->camp_name ?? '—' }}</td>
                        <td><span class="badge badge-blood">{{ $donation->blood_group }}</span></td>
                        <td>{{ $donation->units_collected }}</td>
                        <td><span class="badge text-bg-{{ $donation->screening_badge }}">{{ $donation->screening_label }}</span></td>
                        <td>
                            @if ($donation->certificate?->is_valid)
                                <a href="{{ route('donor.certificates.show', $donation->certificate) }}" class="btn btn-sm btn-outline-brand"><i class="bi bi-patch-check me-1"></i>View</a>
                            @else
                                <span class="text-muted small">{{ $donation->screening_status === 'cleared' ? 'Not available' : 'After verification' }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <x-empty-state :colspan="7" icon="bi-clipboard2" message="You have no donation records yet." />
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($donations->hasPages())<div class="card-footer">{{ $donations->links() }}</div>@endif
    </div>
@endsection
